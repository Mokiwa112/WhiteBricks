<?php
/**
 * One project card. Only ever receives records that passed portfolio_state(),
 * so the image is always a genuine WhiteBricks photograph.
 *
 * @var array $project
 */

$cover = $project['images'][0];
$cover['src'] = url('assets/uploads/' . ltrim($cover['src'], '/'));
?>
<article class="project-card reveal" data-reveal>
    <a class="project-card__link" href="<?= e(url('project.php', ['slug' => $project['slug']])) ?>">
        <div class="project-card__media">
            <img src="<?= e($cover['src']) ?>" width="<?= (int) ($cover['width'] ?? 1200) ?>" height="<?= (int) ($cover['height'] ?? 800) ?>"
                 alt="<?= e(tr($cover['alt'] ?? '')) ?>" loading="lazy" decoding="async">
        </div>
        <div class="project-card__body">
            <p class="project-card__tag"><?= e(tr($project['category'] ?? '')) ?></p>
            <h3><?= e(tr($project['name'])) ?></h3>
            <p class="project-card__loc"><?= icon('pin') ?><?= e(tr($project['location'] ?? '')) ?></p>
            <span class="service-card__cta"><?= e(t('projects.view')) ?><?= icon('arrow') ?></span>
        </div>
    </a>
</article>
