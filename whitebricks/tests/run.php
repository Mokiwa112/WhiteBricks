<?php
/**
 * Phase 1 checks. Run from the project root:   php tests/run.php
 *
 * Covers the approved rules that can be verified without a browser:
 * portfolio modes, stock-image guard, translation parity, services,
 * and the rendered homepage in both languages.
 */

declare(strict_types=1);

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['REQUEST_URI'] = '/';

require dirname(__DIR__) . '/app/bootstrap.php';

$passed = 0;
$failed = 0;

function check(string $label, bool $condition): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "  ok    $label\n";
    } else {
        $failed++;
        echo "  FAIL  $label\n";
    }
}

/** Capture the output of a callable. */
function capture(callable $fn): string
{
    ob_start();
    $fn();
    return (string) ob_get_clean();
}

/** Fake record used only in tests. Marked clearly so it can never be mistaken for real data. */
function fixture_project(string $slug, array $override = []): array
{
    return array_replace([
        'slug'      => $slug,
        'genuine'   => true,
        'featured'  => false,
        'completed' => '2025-01',
        'name'      => ['sw' => 'TEST ' . $slug, 'en' => 'TEST ' . $slug],
        'location'  => ['sw' => 'Test', 'en' => 'Test'],
        'category'  => ['sw' => 'Test', 'en' => 'Test'],
        'images'    => [['src' => 'tests/' . $slug . '.webp', 'width' => 1200, 'height' => 800, 'alt' => ['sw' => 'test', 'en' => 'test']]],
    ], $override);
}

function key_paths(array $array, string $prefix = ''): array
{
    $paths = [];
    foreach ($array as $key => $value) {
        $path = $prefix . $key;
        if (is_array($value)) {
            array_push($paths, ...key_paths($value, $path . '.'));
        } else {
            $paths[] = $path;
        }
    }
    sort($paths);
    return $paths;
}

/* --------------------------------------------------------------------- */
echo "Portfolio rules\n";

check('real data file is empty (no invented projects)', site_projects() === []);
check('0 projects -> mode none', portfolio_state([])['mode'] === WB_PORTFOLIO_NONE);

$one = portfolio_state([fixture_project('a')]);
check('1 project -> mode few, shows 1', $one['mode'] === WB_PORTFOLIO_FEW && count($one['items']) === 1);

$two = portfolio_state([fixture_project('a'), fixture_project('b')]);
check('2 projects -> mode few, shows 2', $two['mode'] === WB_PORTFOLIO_FEW && count($two['items']) === 2);

$three = portfolio_state([fixture_project('a'), fixture_project('b'), fixture_project('c')]);
check('3 projects -> mode featured', $three['mode'] === WB_PORTFOLIO_FEATURED);
check('3 projects, none flagged -> three newest shown', count($three['items']) === 3);

$flagged = portfolio_state([
    fixture_project('a', ['featured' => true]),
    fixture_project('b'),
    fixture_project('c'),
    fixture_project('d', ['featured' => true]),
]);
$slugs = array_column($flagged['items'], 'slug');
sort($slugs);
check('admin-featured projects are the ones shown', $slugs === ['a', 'd']);

$guard = portfolio_state([
    fixture_project('stock', ['genuine' => false]),
    fixture_project('nophoto', ['images' => []]),
    fixture_project('missingflag'),
]);
unset($guard); // evaluated separately below
$stock = portfolio_state([fixture_project('stock', ['genuine' => false])]);
check('non-genuine (stock/placeholder) project is never displayed', $stock['mode'] === WB_PORTFOLIO_NONE);
$nophoto = portfolio_state([fixture_project('nophoto', ['images' => []])]);
check('project without a photograph is not displayed', $nophoto['mode'] === WB_PORTFOLIO_NONE);
$implicit = fixture_project('implicit');
unset($implicit['genuine']);
check('project not explicitly marked genuine is not displayed', portfolio_state([$implicit])['mode'] === WB_PORTFOLIO_NONE);

/* --------------------------------------------------------------------- */
echo "\nServices\n";

$services = site_services();
check('exactly 8 services', count($services) === 8);
check('service slugs are unique', count(array_unique(array_column($services, 'slug'))) === 8);
check('?service=roofing resolves', service_by_slug('roofing') !== null);
check('unknown service slug is rejected', service_by_slug('../etc/passwd') === null);
$complete = true;
foreach ($services as $s) {
    foreach (['sw', 'en'] as $l) {
        $complete = $complete && !empty($s['name'][$l]) && !empty($s['summary'][$l]);
    }
}
check('every service has Kiswahili and English name and summary', $complete);

/* --------------------------------------------------------------------- */
echo "\nTranslations\n";

check('SW and EN files have identical keys', key_paths(wb_load_strings('sw')) === key_paths(wb_load_strings('en')));
check('SW is the default language', wb_lang() === 'sw');
check('approved English tagline is exact', wb_load_strings('en')['hero']['title_a'] . ' ' . wb_load_strings('en')['hero']['title_b'] === 'Building Your Vision, Brick by Brick.');

/* --------------------------------------------------------------------- */
echo "\nRendered homepage\n";

foreach (['sw', 'en'] as $l) {
    wb_lang($l);
    $html = capture(static fn () => render('home', ['page' => 'home', 'bodyClass' => 'page-home']));

    check("[$l] <html lang> is set", str_contains($html, '<html lang="' . $l . '">'));
    check("[$l] header has the quote button", substr_count($html, t('cta.quote')) >= 3);
    check("[$l] hero has Tazama Miradi / View Projects", str_contains($html, '>' . t('cta.projects') . '<'));
    check("[$l] SW | EN switch present", str_contains($html, 'hreflang="sw"') && str_contains($html, 'hreflang="en"'));
    check("[$l] 8 service cards", substr_count($html, 'class="service-card ') === 8);
    check("[$l] every service card carries ?service=", substr_count($html, 'quotation.php?service=') >= 8);
    check("[$l] five process steps", substr_count($html, 'class="step ') === 5);
    check("[$l] floating WhatsApp button present", str_contains($html, 'class="wa-float"'));
    check("[$l] projects section in 'none' mode has no project cards or images", !str_contains($html, 'project-card') && !str_contains($html, 'assets/uploads'));
    check("[$l] no invented contact details (no tel:/mailto:/wa.me)", !preg_match('/tel:|mailto:|wa\.me/', $html));
    check("[$l] no unresolved translation keys", !preg_match('/>\s*(?:hero|intro|services|projects|why|process|cta_band|footer|nav|cta)\.[a-z_.]+\s*</', $html));
}

wb_lang('sw');
$withProjects = capture(static fn () => section('projects', ['portfolio' => $three]));
check('featured mode renders 3 project cards', substr_count($withProjects, 'class="project-card ') === 3);
$noProjects = capture(static fn () => section('projects', ['portfolio' => portfolio_state([])]));
check('none mode renders the expertise panel', str_contains($noProjects, 'class="expertise"'));

/* --------------------------------------------------------------------- */
echo "\nContact handling\n";

check('whatsapp_url() is null while no number is configured', whatsapp_url() === null);
check('floating button falls back to the quotation page', whatsapp_href() === quote_url());

echo "\n$passed passed, $failed failed\n";
exit($failed === 0 ? 0 : 1);
