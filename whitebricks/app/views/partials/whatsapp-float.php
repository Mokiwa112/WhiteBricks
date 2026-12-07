<?php
/**
 * Floating WhatsApp button, shown on mobile and tablet only (Approved Decisions Log, item 2).
 * Links to the direct WhatsApp chat once a number is set in config/site.php;
 * until then it falls back to the quotation page so it never dead-ends.
 */
?>
<a class="wa-float" href="<?= e(whatsapp_href()) ?>"<?= whatsapp_url() ? ' target="_blank" rel="noopener"' : '' ?> aria-label="<?= e(t('whatsapp.aria')) ?>">
    <?= icon('chat') ?>
    <span><?= e(t('whatsapp.label')) ?></span>
</a>
