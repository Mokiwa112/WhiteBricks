<?php
/**
 * GENUINE WhiteBricks projects only.
 *
 * This list is intentionally empty: no real project photographs exist yet.
 * Never add stock images or placeholders here. portfolio_state() ignores any
 * record that is not marked 'genuine' => true or has no photographs.
 *
 * Shape of one record (kept identical to what the Projects admin module will
 * store later), shown as a comment so it is never loaded by accident:
 *
 *   [
 *       'slug'      => 'example-project',            // used in project.php?slug=...
 *       'genuine'   => true,                         // must be true to be displayed
 *       'featured'  => true,                         // chosen by an admin
 *       'completed' => '2025-06',                    // used for newest-first ordering
 *       'name'      => ['sw' => '...', 'en' => '...'],
 *       'location'  => ['sw' => '...', 'en' => '...'],
 *       'category'  => ['sw' => '...', 'en' => '...'],
 *       'images'    => [
 *           [
 *               'src'    => 'projects/example-project/1.webp', // relative to assets/uploads/
 *               'width'  => 1200,
 *               'height' => 800,
 *               'alt'    => ['sw' => '...', 'en' => '...'],
 *           ],
 *       ],
 *   ]
 */

declare(strict_types=1);

return [];
