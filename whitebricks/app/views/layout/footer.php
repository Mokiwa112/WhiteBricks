<?php
/**
 * Shared page footer, floating WhatsApp button and script include.
 * Contact lines that are not configured yet are simply left out (nothing is invented).
 */

$whatsapp = whatsapp_url();
$phone    = trim((string) wb_config('contact.phone', ''));
$email    = trim((string) wb_config('contact.email', ''));
$home     = url('');
?>
</main>

<footer class="site-footer on-dark" id="contact">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="logo" href="<?= e($home) ?>" aria-label="WHITEBRICKS">
                    <span class="logo__white">WHITE</span><span class="logo__bricks">BRICKS</span>
                </a>
                <p class="footer-brand__tagline"><?= e(t('hero.title_a')) ?> <?= e(t('hero.title_b')) ?></p>
                <p class="footer-brand__about"><?= e(t('footer.about')) ?></p>
            </div>

            <nav class="footer-col" aria-label="<?= e(t('footer.links')) ?>">
                <h2 class="footer-col__title"><?= e(t('footer.links')) ?></h2>
                <ul>
<?php foreach (nav_items($page ?? '') as $item): ?>
                    <li><a href="<?= e($item['href']) ?>"><?= e(t('nav.' . $item['key'])) ?></a></li>
<?php endforeach; ?>
                </ul>
            </nav>

            <nav class="footer-col" aria-label="<?= e(t('footer.services')) ?>">
                <h2 class="footer-col__title"><?= e(t('footer.services')) ?></h2>
                <ul>
<?php foreach (site_services() as $service): ?>
                    <li><a href="<?= e(quote_url($service['slug'])) ?>"><?= e(tr($service['name'])) ?></a></li>
<?php endforeach; ?>
                </ul>
            </nav>

            <div class="footer-col">
                <h2 class="footer-col__title"><?= e(t('footer.contact')) ?></h2>
                <ul class="footer-contact">
                    <li><?= icon('pin') ?><span><?= e((string) wb_config('location')) ?></span></li>
<?php if ($whatsapp): ?>
                    <li><?= icon('chat') ?><a href="<?= e($whatsapp) ?>" rel="noopener" target="_blank">WhatsApp</a></li>
<?php endif; ?>
<?php if ($phone !== ''): ?>
                    <li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a></li>
<?php endif; ?>
<?php if ($email !== ''): ?>
                    <li><?= icon('mail') ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li>
<?php endif; ?>
                </ul>
                <a class="btn btn--gold btn--sm footer-cta" href="<?= e(quote_url()) ?>"><?= e(t('cta.quote')) ?></a>
            </div>
        </div>

        <p class="footer-legal">&copy; <?= e(date('Y')) ?> WHITEBRICKS. <?= e(t('footer.rights')) ?></p>
    </div>
</footer>

<?php partial('whatsapp-float'); ?>

<script src="<?= e(asset('js/main.js')) ?>" defer></script>
</body>
</html>
