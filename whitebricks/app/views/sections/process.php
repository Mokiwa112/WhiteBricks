<?php
/** The approved five-step work process, with emphasis on drawings, measurements and supervision. */

$steps = t_list('process.steps');
?>
<section class="section" id="process" aria-labelledby="process-title">
    <div class="container">
        <header class="section__head reveal" data-reveal>
            <p class="kicker"><?= e(t('process.kicker')) ?></p>
            <h2 id="process-title" class="h2"><?= e(t('process.title')) ?></h2>
        </header>

        <ol class="steps">
<?php foreach ($steps as $i => $step): ?>
            <li class="step reveal" data-reveal>
                <span class="step__num" aria-hidden="true"><?= $i + 1 ?></span>
                <h3><?= e($step['title']) ?></h3>
                <p><?= e($step['text']) ?></p>
            </li>
<?php endforeach; ?>
        </ol>

        <p class="callout reveal" data-reveal>
            <?= icon('blueprint') ?>
            <span><?= e(t('process.callout')) ?></span>
        </p>
    </div>
</section>
