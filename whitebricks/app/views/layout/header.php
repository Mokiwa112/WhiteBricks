<?php
/**
 * Shared page header: <head>, skip link, site header and navigation.
 *
 * Variables (all optional): $page, $pageTitle, $metaDescription, $bodyClass, $preload.
 */

$lang        = wb_lang();
$title       = $pageTitle ?? t('meta.title');
$description = $metaDescription ?? t('meta.description');
$page        = $page ?? '';
$languages   = wb_languages();
?>
<!doctype html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="theme-color" content="#243D35">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="WHITEBRICKS">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:locale" content="<?= $lang === 'sw' ? 'sw_TZ' : 'en_US' ?>">

    <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">

    <!-- Fonts: Manrope (headings) and Inter (body), font-display: swap. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Manrope:wght@600;700;800&amp;display=swap">

<?php if (!empty($preload)): ?>
    <link rel="preload" as="image" href="<?= e($preload) ?>">
<?php endif; ?>
    <link rel="stylesheet" href="<?= e(asset('css/main.css')) ?>">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<a class="skip-link" href="#main"><?= e(t('nav.skip')) ?></a>

<header class="site-header on-dark" data-header>
    <div class="container site-header__inner">
        <a class="logo" href="<?= e(url('')) ?>" aria-label="WHITEBRICKS">
            <span class="logo__white">WHITE</span><span class="logo__bricks">BRICKS</span>
        </a>

        <nav class="nav" id="site-nav" data-nav aria-label="<?= e(t('nav.primary')) ?>">
            <ul class="nav__list">
<?php foreach (nav_items($page) as $item): ?>
                <li>
                    <a class="nav__link" href="<?= e($item['href']) ?>"<?= $item['current'] ? ' aria-current="page"' : '' ?>><?= e(t('nav.' . $item['key'])) ?></a>
                </li>
<?php endforeach; ?>
                <li class="nav__cta-item">
                    <a class="btn btn--gold btn--block" href="<?= e(quote_url()) ?>"><?= e(t('cta.quote')) ?></a>
                </li>
            </ul>
        </nav>

        <div class="site-header__actions">
            <div class="lang" role="group" aria-label="<?= e(t('nav.language')) ?>">
<?php $first = true; foreach ($languages as $code => $label): ?>
<?php if (!$first): ?>
                <span class="lang__sep" aria-hidden="true">|</span>
<?php endif; $first = false; ?>
                <a href="<?= e(lang_switch_url($code)) ?>" lang="<?= e($code) ?>" hreflang="<?= e($code) ?>" title="<?= e($label) ?>"<?= $code === $lang ? ' aria-current="true"' : '' ?>><?= e(strtoupper($code)) ?></a>
<?php endforeach; ?>
            </div>

            <a class="btn btn--gold btn--sm header-cta" href="<?= e(quote_url()) ?>"><?= e(t('cta.quote')) ?></a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav"
                    aria-label="<?= e(t('nav.menu_open')) ?>" data-nav-toggle
                    data-label-open="<?= e(t('nav.menu_open')) ?>" data-label-close="<?= e(t('nav.menu_close')) ?>">
                <?= icon('menu', 'icon--menu') ?>
                <?= icon('close', 'icon--close') ?>
            </button>
        </div>
    </div>
</header>

<main id="main">
