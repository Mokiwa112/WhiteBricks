<?php
/** Building Resources (Phase 1 placeholder). */

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

render('resources', [
    'page'      => 'resources',
    'pageTitle' => t('resources.title') . ' | WHITEBRICKS',
    'bodyClass' => 'page-resources',
]);
