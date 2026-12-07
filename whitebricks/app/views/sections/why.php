<?php
/** Why Choose WhiteBricks. Every point is taken from the approved brief. */

$items = t_list('why.items');
$icons = ['award', 'blueprint', 'hardhat', 'layers'];
?>
<section class="section section--dark on-dark" id="why-us" aria-labelledby="why-title">
    <div class="container">
        <header class="section__head reveal" data-reveal>
            <p class="kicker kicker--on-dark"><?= e(t('why.kicker')) ?></p>
            <h2 id="why-title" class="h2"><?= e(t('why.title')) ?></h2>
        </header>

        <ul class="why-grid">
<?php foreach ($items as $i => $item): ?>
            <li class="why-card reveal" data-reveal>
                <span class="why-card__icon"><?= icon($icons[$i] ?? 'check') ?></span>
                <h3><?= e($item['title']) ?></h3>
                <p><?= e($item['text']) ?></p>
            </li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
