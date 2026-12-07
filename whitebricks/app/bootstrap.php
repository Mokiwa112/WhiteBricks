<?php
/**
 * Loaded first by every public page.
 * Defines paths, loads helpers, resolves the language.
 */

declare(strict_types=1);

define('WB_ROOT', dirname(__DIR__));
define('WB_APP', __DIR__);

require WB_APP . '/helpers.php';
require WB_APP . '/i18n.php';
require WB_APP . '/data.php';
require WB_APP . '/portfolio.php';

if (PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    // The page changes with the language cookie, so shared caches must not mix them up.
    header('Vary: Cookie');

    wb_boot_language();
}
