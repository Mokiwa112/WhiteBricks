<?php
/**
 * Services overview: one icon card per approved service.
 * Each card links to the quotation form with ?service=<slug>.
 *
 * @var array $services
 */
?>
<section class="section section--tint" id="services" aria-labelledby="services-title">
    <div class="container">
        <header class="section__head reveal" data-reveal>
            <p class="kicker"><?= e(t('services.kicker')) ?></p>
            <h2 id="services-title" class="h2"><?= e(t('services.title')) ?></h2>
            <p class="section__lead"><?= e(t('services.lead')) ?></p>
        </header>

        <div class="services-grid">
<?php foreach ($services as $service): ?>
            <?php partial('service-card', ['service' => $service]); ?>
<?php endforeach; ?>
        </div>
    </div>
</section>
