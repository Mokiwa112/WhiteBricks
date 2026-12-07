<?php
/**
 * Data access seam.
 *
 * Phase 1 reads plain PHP arrays from app/data/. When the database arrives,
 * only the bodies of these functions change (to MySQL queries). The templates
 * keep calling the same functions and receive the same array shape.
 */

declare(strict_types=1);

/** The eight approved services, in display order. */
function site_services(): array
{
    static $services = null;
    return $services ??= require WB_APP . '/data/services.php';
}

function service_by_slug(string $slug): ?array
{
    foreach (site_services() as $service) {
        if ($service['slug'] === $slug) {
            return $service;
        }
    }
    return null;
}

/** All project records. Phase 1: genuine projects only, currently none. */
function site_projects(): array
{
    static $projects = null;
    return $projects ??= require WB_APP . '/data/projects.php';
}
