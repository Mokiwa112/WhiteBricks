<?php
/**
 * Language handling: Kiswahili (default) and English.
 *
 * - Interface text lives in app/lang/{sw,en}.php and is read with t('group.key').
 * - Content records (services, projects) carry their own ['sw' => ..., 'en' => ...]
 *   values and are read with tr(). This mirrors how the database will store them later.
 * - The visitor's choice is kept in a cookie and changed with ?lang=sw|en.
 */

declare(strict_types=1);

/** Current language code. Pass a code to override (used at boot and in tests). */
function wb_lang(?string $set = null): string
{
    static $lang = null;
    if ($set !== null) {
        $lang = $set;
    }
    return $lang ??= (string) wb_config('default_lang', 'sw');
}

function wb_languages(): array
{
    return (array) wb_config('languages', []);
}

function wb_load_strings(string $lang): array
{
    static $cache = [];
    if (!isset($cache[$lang])) {
        $file = WB_APP . '/lang/' . $lang . '.php';
        $cache[$lang] = is_file($file) ? require $file : [];
    }
    return $cache[$lang];
}

function wb_lookup(array $strings, string $key): mixed
{
    $value = $strings;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return null;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Language fallback order: current, then site default, then English. */
function wb_fallbacks(): array
{
    return array_values(array_unique([wb_lang(), (string) wb_config('default_lang', 'sw'), 'en']));
}

/** Translate a string key. Returns the key itself if it is missing everywhere. */
function t(string $key, array $replace = []): string
{
    foreach (wb_fallbacks() as $lang) {
        $value = wb_lookup(wb_load_strings($lang), $key);
        if (is_string($value)) {
            return $replace ? strtr($value, $replace) : $value;
        }
    }
    return $key;
}

/** Translate a key that holds a list (for example the process steps). */
function t_list(string $key): array
{
    foreach (wb_fallbacks() as $lang) {
        $value = wb_lookup(wb_load_strings($lang), $key);
        if (is_array($value)) {
            return $value;
        }
    }
    return [];
}

/** Pick the current language from a content field: ['sw' => '...', 'en' => '...']. */
function tr(array|string|null $field): string
{
    if (!is_array($field)) {
        return (string) $field;
    }
    foreach (wb_fallbacks() as $lang) {
        if (isset($field[$lang]) && $field[$lang] !== '') {
            return (string) $field[$lang];
        }
    }
    return (string) (reset($field) ?: '');
}

/** URL that switches language while keeping the rest of the query string. */
function lang_switch_url(string $lang): string
{
    $query = $_GET;
    $query['lang'] = $lang;
    return wb_request_path() . '?' . http_build_query($query);
}

/**
 * Web requests only: apply ?lang=xx (store it in a cookie and redirect to the
 * clean URL), otherwise use the cookie, otherwise the default language.
 */
function wb_boot_language(): void
{
    $available = array_keys(wb_languages());
    $default = (string) wb_config('default_lang', 'sw');

    $requested = $_GET['lang'] ?? null;
    if (is_string($requested) && in_array($requested, $available, true)) {
        setcookie('wb_lang', $requested, [
            'expires'  => time() + 31536000,
            'path'     => '/',
            'secure'   => is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $query = $_GET;
        unset($query['lang']);
        $target = wb_request_path() . ($query ? '?' . http_build_query($query) : '');
        header('Location: ' . $target, true, 303);
        exit;
    }

    $cookie = $_COOKIE['wb_lang'] ?? null;
    wb_lang(is_string($cookie) && in_array($cookie, $available, true) ? $cookie : $default);
}
