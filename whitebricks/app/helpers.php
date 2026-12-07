<?php
/**
 * Small, framework-free helpers shared by every page.
 */

declare(strict_types=1);

/* ---------------------------------------------------------------------
 * Configuration and escaping
 * ------------------------------------------------------------------- */

/** Read a value from config/site.php using dot notation: wb_config('contact.phone'). */
function wb_config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;
    if ($config === null) {
        $config = require WB_ROOT . '/config/site.php';
    }
    if ($key === null) {
        return $config;
    }

    $value = $config;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** HTML-escape. Every dynamic value printed in a template goes through this. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* ---------------------------------------------------------------------
 * URLs and assets
 * ------------------------------------------------------------------- */

function base_path(): string
{
    $configured = wb_config('base_path');
    if (is_string($configured)) {
        return rtrim($configured, '/');
    }

    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    return ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
}

function url(string $path = '', array $query = []): string
{
    $url = base_path() . '/' . ltrim($path, '/');
    if ($query) {
        $url .= '?' . http_build_query($query);
    }
    return $url;
}

/** URL of a file under public/assets, with a cache-busting version when the file is found. */
function asset(string $path): string
{
    $file = WB_ROOT . '/public/assets/' . $path;
    $version = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('assets/' . $path) . $version;
}

function quote_url(?string $serviceSlug = null): string
{
    return url('quotation.php', $serviceSlug ? ['service' => $serviceSlug] : []);
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

/** Current request path, made safe to use in a redirect (never starts with "//"). */
function wb_request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = is_string($path) ? str_replace('\\', '', $path) : '/';
    return '/' . ltrim($path, '/');
}

/* ---------------------------------------------------------------------
 * WhatsApp
 * ------------------------------------------------------------------- */

/**
 * Direct WhatsApp chat link, or null while no valid number is configured.
 * (Automatic API notifications are a later phase; this is only the customer link.)
 */
function whatsapp_url(?string $message = null): ?string
{
    $number = preg_replace('/\D+/', '', (string) wb_config('contact.whatsapp_number', ''));
    if ($number === '' || strlen($number) < 9 || strlen($number) > 15) {
        return null;
    }

    $message ??= t('whatsapp.message');
    return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
}

/** WhatsApp link when configured; otherwise the quotation page so the button never dead-ends. */
function whatsapp_href(): string
{
    return whatsapp_url() ?? quote_url();
}

/* ---------------------------------------------------------------------
 * Icons
 * ------------------------------------------------------------------- */

/** Inline reference to a symbol in assets/img/icons.svg. */
function icon(string $name, string $class = ''): string
{
    $href = e(asset('img/icons.svg') . '#i-' . $name);
    $classes = 'icon' . ($class !== '' ? ' ' . e($class) : '');

    return '<svg class="' . $classes . '" aria-hidden="true" focusable="false"><use href="' . $href . '"></use></svg>';
}

/* ---------------------------------------------------------------------
 * Navigation
 * ------------------------------------------------------------------- */

/**
 * Main navigation. About, Services, Projects and Contact point to homepage sections
 * for now; they become real pages in later phases without changing the templates.
 */
function nav_items(string $currentPage = ''): array
{
    $home = url('');

    return [
        ['key' => 'home',      'href' => $home,                         'current' => $currentPage === 'home'],
        ['key' => 'about',     'href' => $home . '#about',              'current' => false],
        ['key' => 'services',  'href' => $home . '#services',           'current' => false],
        ['key' => 'projects',  'href' => $home . '#projects',           'current' => false],
        ['key' => 'resources', 'href' => url('resources.php'),          'current' => $currentPage === 'resources'],
        ['key' => 'contact',   'href' => $home . '#contact',            'current' => false],
    ];
}

/* ---------------------------------------------------------------------
 * Template rendering
 * ------------------------------------------------------------------- */

/** Include a template file with $vars available as local variables. */
function wb_include(string $file, array $vars = []): void
{
    (static function (string $__file, array $__vars): void {
        extract($__vars, EXTR_SKIP);
        require $__file;
    })($file, $vars);
}

function partial(string $name, array $vars = []): void
{
    wb_include(WB_APP . '/views/partials/' . $name . '.php', $vars);
}

function section(string $name, array $vars = []): void
{
    wb_include(WB_APP . '/views/sections/' . $name . '.php', $vars);
}

/** Render a full page: shared header, the page view, shared footer. */
function render(string $page, array $vars = []): void
{
    $vars['page'] ??= $page;

    wb_include(WB_APP . '/views/layout/header.php', $vars);
    wb_include(WB_APP . '/views/pages/' . $page . '.php', $vars);
    wb_include(WB_APP . '/views/layout/footer.php', $vars);
}
