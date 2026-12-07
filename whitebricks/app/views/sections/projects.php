<?php
/**
 * Projects section (#projects). Behaviour follows the approved portfolio rules:
 *
 *   none     -> experience and expertise panel, no project imagery at all
 *   few      -> the one or two genuine projects
 *   featured -> admin-selected featured projects (three or more genuine projects exist)
 *
 * @var array{mode: string, items: array, total: int} $portfolio
 */

$mode = $portfolio['mode'];
$items = $portfolio['items'];
$expertiseIcons = ['blueprint', 'ruler', 'hardhat'];
?>
<section class="section" id="projects" aria-labelledby="projects-title">
    <div class="container">
<?php if ($mode === WB_PORTFOLIO_NONE): ?>
        <div class="panel reveal" data-reveal>
            <div>
                <p class="kicker"><?= e(t('projects.none.kicker')) ?></p>
                <h2 id="projects-title" class="h2"><?= e(t('projects.none.title')) ?></h2>
                <p><?= e(t('projects.none.text')) ?></p>
                <div class="panel__actions">
                    <a class="btn btn--green" href="<?= e(quote_url()) ?>"><?= e(t('cta.quote')) ?><?= icon('arrow') ?></a>
                </div>
            </div>
            <ul class="expertise">
<?php foreach (t_list('projects.none.expertise') as $i => $label): ?>
                <li class="expertise__item"><?= icon($expertiseIcons[$i] ?? 'check') ?><span><?= e($label) ?></span></li>
<?php endforeach; ?>
            </ul>
        </div>
<?php else: ?>
        <header class="section__head reveal" data-reveal>
            <p class="kicker"><?= e(t('projects.' . $mode . '.kicker')) ?></p>
            <h2 id="projects-title" class="h2"><?= e(t('projects.' . $mode . '.title')) ?></h2>
        </header>

        <div class="project-grid project-grid--<?= e($mode) ?>">
<?php foreach ($items as $project): ?>
            <?php partial('project-card', ['project' => $project]); ?>
<?php endforeach; ?>
        </div>
<?php endif; ?>
    </div>
</section>
