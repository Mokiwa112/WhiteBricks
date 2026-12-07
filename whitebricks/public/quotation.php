<?php
/**
 * Quotation page (Phase 1 placeholder).
 * Reads ?service=<slug>; unknown values are ignored.
 */

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$slug = isset($_GET['service']) && is_string($_GET['service']) ? $_GET['service'] : '';
$service = $slug !== '' ? service_by_slug($slug) : null;

render('quotation', [
    'page'      => 'quotation',
    'pageTitle' => t('quotation.title') . ' | WHITEBRICKS',
    'bodyClass' => 'page-quotation',
    'service'   => $service,
]);
