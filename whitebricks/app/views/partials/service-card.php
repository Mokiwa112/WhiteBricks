<?php
/**
 * One service card. The whole card links to the quotation form with the
 * service pre-selected through ?service=<slug>.
 *
 * @var array $service
 */
?>
<a class="service-card reveal" data-reveal href="<?= e(quote_url($service['slug'])) ?>">
    <span class="service-card__icon"><?= icon($service['icon']) ?></span>
    <h3><?= e(tr($service['name'])) ?></h3>
    <p><?= e(tr($service['summary'])) ?></p>
    <span class="service-card__cta"><?= e(t('services.card_cta')) ?><?= icon('arrow') ?></span>
</a>
