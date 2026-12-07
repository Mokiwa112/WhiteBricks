<?php
/**
 * Portfolio rules (Approved Decisions Log, item 3).
 *
 *   no genuine projects  -> mode "none":     show experience and expertise instead
 *   one or two           -> mode "few":      show those projects
 *   three or more        -> mode "featured": show the admin-selected featured projects
 *
 * A project only counts when it is explicitly marked genuine AND has at least
 * one real photograph. Stock images and placeholders can therefore never be
 * shown as completed WhiteBricks work.
 */

declare(strict_types=1);

const WB_PORTFOLIO_NONE     = 'none';
const WB_PORTFOLIO_FEW      = 'few';
const WB_PORTFOLIO_FEATURED = 'featured';

/** Whether a project record may be presented as completed WhiteBricks work. */
function project_is_displayable(array $project): bool
{
    return ($project['genuine'] ?? false) === true
        && !empty($project['images'])
        && is_array($project['images']);
}

/**
 * @param array $projects  Raw project records (see app/data/projects.php for the shape).
 * @param int   $limit     Maximum projects shown on the homepage in "featured" mode.
 * @return array{mode: string, items: array, total: int}
 */
function portfolio_state(array $projects, int $limit = 6): array
{
    $genuine = array_values(array_filter($projects, 'project_is_displayable'));

    // Newest first.
    usort($genuine, static fn (array $a, array $b): int => strcmp((string) ($b['completed'] ?? ''), (string) ($a['completed'] ?? '')));

    $total = count($genuine);

    if ($total === 0) {
        return ['mode' => WB_PORTFOLIO_NONE, 'items' => [], 'total' => 0];
    }

    if ($total < 3) {
        return ['mode' => WB_PORTFOLIO_FEW, 'items' => $genuine, 'total' => $total];
    }

    // Three or more: the admin chooses which projects are featured.
    $featured = array_values(array_filter($genuine, static fn (array $p): bool => ($p['featured'] ?? false) === true));
    if (!$featured) {
        $featured = array_slice($genuine, 0, 3); // Nothing flagged yet: show the three newest.
    }

    return ['mode' => WB_PORTFOLIO_FEATURED, 'items' => array_slice($featured, 0, $limit), 'total' => $total];
}
