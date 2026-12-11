<?php
defined('CPG') or exit;
$email = setting('contact_email');
$phone = setting('contact_phone');
$socials = array_filter([
    'Instagram' => setting('social_instagram'),
    'Facebook'  => setting('social_facebook'),
    'TikTok'    => setting('social_tiktok'),
    'YouTube'   => setting('social_youtube'),
], fn($u) => preg_match('#^https?://#', $u));
?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <a class="brand brand-footer mb-3 d-inline-flex" href="<?= url() ?>" aria-label="<?= e(setting('site_name', 'Child’s Play GTA')) ?> — home">
          <?php require APP_ROOT . '/includes/logo.php'; ?>
        </a>
        <p class="footer-tagline"><?= e(setting('site_tagline', 'Where kids play and grow.')) ?></p>
        <p class="small footer-muted mb-0"><?= tp('footer.about') ?></p>
      </div>
      <div class="col-6 col-lg-2">
        <h2 class="footer-heading">Explore</h2>
        <ul class="list-unstyled footer-links">
          <li><a href="<?= url('programs') ?>"><?= t('nav.programs') ?></a></li>
          <li><a href="<?= url('join') ?>"><?= t('cta.primary') ?></a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h2 class="footer-heading">Info</h2>
        <ul class="list-unstyled footer-links">
          <li><a href="<?= url('about') ?>"><?= t('nav.about') ?></a></li>
          <li><a href="<?= url('faq') ?>"><?= t('nav.faq') ?></a></li>
          <li><a href="<?= url('contact') ?>"><?= t('nav.contact') ?></a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h2 class="footer-heading">Get in touch</h2>
        <ul class="list-unstyled footer-links">
          <li><?= t('footer.area') ?></li>
          <?php if ($email !== ''): ?><li><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li><?php endif; ?>
          <?php if ($phone !== ''): ?><li><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a></li><?php endif; ?>
        </ul>
        <?php if ($socials): ?>
          <ul class="list-inline footer-social mb-0">
            <?php foreach ($socials as $name => $href): ?>
              <li class="list-inline-item"><a href="<?= e($href) ?>" rel="noopener" target="_blank"><?= e($name) ?></a></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <a class="btn btn-brand mt-3" href="<?= e(primary_cta()['href']) ?>" data-track="cta_click" data-track-label="footer"><?= e(primary_cta()['label']) ?></a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> <?= t('footer.copyright') ?>. All rights reserved.</span>
      <span>
        <a href="<?= url('privacy') ?>">Privacy</a>
        <a href="<?= url('terms') ?>">Terms</a>
        <button type="button" class="link-button" id="cookieSettings" hidden>Cookie settings</button>
      </span>
    </div>
  </div>
</footer>

<div class="consent-banner" id="consentBanner" role="dialog" aria-live="polite" aria-label="Cookie consent" hidden>
  <div class="container d-flex flex-column flex-md-row gap-3 align-items-md-center">
    <p class="mb-0 small"><?= t('cookie.text') ?> <a href="<?= url('privacy') ?>">Learn more</a>.</p>
    <div class="d-flex gap-2 ms-md-auto flex-shrink-0">
      <button type="button" class="btn btn-outline-light btn-sm" data-consent="deny">Decline</button>
      <button type="button" class="btn btn-brand btn-sm" data-consent="accept">Accept</button>
    </div>
  </div>
</div>

<script src="<?= asset('vendor/jquery.min.js') ?>"></script>
<script src="<?= asset('vendor/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/site.js') ?>"></script>
<?php foreach (($page['scripts'] ?? []) as $s): ?>
<script src="<?= asset($s) ?>"></script>
<?php endforeach; ?>
</body>
</html>
