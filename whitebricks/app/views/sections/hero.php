<?php
/**
 * Hero: approved headline and the two primary actions.
 * The image is a static, temporary architectural line illustration (not a photo
 * and not a WhiteBricks project). Replace it with a real optimized photograph
 * (WebP) when one is available.
 */

$facts = t_list('hero.facts');
?>
<section class="hero section--dark on-dark" aria-labelledby="hero-title">
    <div class="container hero__grid">
        <div class="hero__copy">
            <p class="kicker kicker--on-dark"><?= e(t('hero.eyebrow')) ?></p>
            <h1 class="hero__title" id="hero-title">
                <?= e(t('hero.title_a')) ?>
                <span><?= e(t('hero.title_b')) ?></span>
            </h1>
            <p class="hero__lead"><?= e(t('hero.lead')) ?></p>

            <div class="hero__actions">
                <a class="btn btn--gold btn--lg" href="<?= e(quote_url()) ?>"><?= e(t('cta.quote')) ?><?= icon('arrow') ?></a>
                <a class="btn btn--outline-light btn--lg" href="#projects"><?= e(t('cta.projects')) ?></a>
            </div>

            <ul class="hero__facts">
<?php foreach ($facts as $fact): ?>
                <li><?= e($fact) ?></li>
<?php endforeach; ?>
            </ul>
        </div>

        <div class="hero__art">
            <img src="<?= e(asset('img/hero-architecture.svg')) ?>" width="800" height="640" alt="" decoding="async" fetchpriority="high">
        </div>
    </div>
</section>
