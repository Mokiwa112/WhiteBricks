<?php
/** Closing call to action (#quote). Primary: quotation. Secondary: WhatsApp when a number is configured. */

$whatsapp = whatsapp_url();
?>
<section class="section section--dark section--bricks on-dark cta-band" id="quote" aria-labelledby="cta-title">
    <div class="container cta-band__inner reveal" data-reveal>
        <h2 id="cta-title" class="h2"><?= e(t('cta_band.title')) ?></h2>
        <p class="cta-band__text"><?= e(t('cta_band.text')) ?></p>
        <div class="cta-band__actions">
            <a class="btn btn--gold btn--lg" href="<?= e(quote_url()) ?>"><?= e(t('cta.quote')) ?><?= icon('arrow') ?></a>
<?php if ($whatsapp): ?>
            <a class="btn btn--outline-light btn--lg" href="<?= e($whatsapp) ?>" rel="noopener" target="_blank"><?= icon('chat') ?><?= e(t('cta.whatsapp')) ?></a>
<?php endif; ?>
        </div>
    </div>
</section>
