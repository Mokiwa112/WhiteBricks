<?php
/** Business introduction (homepage section #about). Facts come from the project brief only. */

$pillars = t_list('intro.pillars');
$pillarIcons = ['award', 'blueprint', 'hardhat'];
?>
<section class="section" id="about" aria-labelledby="about-title">
    <div class="container intro__grid">
        <div class="intro__copy reveal" data-reveal>
            <p class="kicker"><?= e(t('intro.kicker')) ?></p>
            <h2 id="about-title" class="h2"><?= e(t('intro.title')) ?></h2>
            <p><?= e(t('intro.p1')) ?></p>
            <p><?= e(t('intro.p2')) ?></p>
            <p><?= e(t('intro.p3')) ?></p>
        </div>

        <ul class="pillars reveal" data-reveal>
<?php foreach ($pillars as $i => $pillar): ?>
            <li class="pillar">
                <span class="pillar__icon"><?= icon($pillarIcons[$i] ?? 'check') ?></span>
                <span>
                    <strong class="pillar__title"><?= e($pillar['title']) ?></strong>
                    <span class="pillar__text"><?= e($pillar['text']) ?></span>
                </span>
            </li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
