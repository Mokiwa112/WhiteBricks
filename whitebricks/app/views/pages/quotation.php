<?php
/**
 * Quotation page: Phase 1 placeholder.
 * It already reads ?service=... (validated against the approved list) so the
 * service cards on the homepage can be tested end to end. The real form,
 * MySQL storage and reference numbers arrive in a later phase.
 *
 * @var array|null $service  The matched service record, or null.
 */

$whatsapp = whatsapp_url();
?>
<section class="section page-simple">
    <div class="container container--narrow">
        <p class="kicker"><?= e(t('cta.quote')) ?></p>
        <h1 class="h1"><?= e(t('quotation.title')) ?></h1>

<?php if (!empty($service)): ?>
        <p class="selected-service">
            <?= icon($service['icon']) ?>
            <span><strong><?= e(t('quotation.selected_service')) ?>:</strong> <?= e(tr($service['name'])) ?></span>
        </p>
<?php endif; ?>

        <p><?= e(t('quotation.notice')) ?></p>

        <div class="page-simple__actions">
<?php if ($whatsapp): ?>
            <p><?= e(t('quotation.whatsapp_hint')) ?></p>
            <a class="btn btn--green" href="<?= e($whatsapp) ?>" rel="noopener" target="_blank"><?= icon('chat') ?><?= e(t('cta.whatsapp')) ?></a>
<?php endif; ?>
            <a class="btn btn--outline-dark" href="<?= e(url('')) ?>"><?= e(t('quotation.back')) ?></a>
        </div>
    </div>
</section>
