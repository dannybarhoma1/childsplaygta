<?php
defined('CPG') or exit;

$navItems = [
    'programs' => t_raw('nav.programs'),
    'about'    => t_raw('nav.about'),
    'faq'      => t_raw('nav.faq'),
    'contact'  => t_raw('nav.contact'),
];
$active = $page['nav'] ?? '';
$cta = primary_cta();
$announce = setting('announcement_enabled') === '1' ? setting('announcement_text') : '';
$siteName = setting('site_name', 'Child’s Play GTA');
?>
<?php if ($announce !== ''): ?>
<div class="announce-bar" role="region" aria-label="Announcement">
  <div class="container">
    <?php $link = setting('announcement_link'); ?>
    <?php if ($link !== '' && preg_match('#^(/|https?://)#', $link)): ?>
      <a href="<?= e($link) ?>"><?= e($announce) ?> <span aria-hidden="true">→</span></a>
    <?php else: ?>
      <?= e($announce) ?>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>

<header class="site-header" id="siteHeader">
  <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand brand" href="<?= url() ?>" aria-label="<?= e($siteName) ?> — home">
        <?php require APP_ROOT . '/includes/logo.php'; ?>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
              aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <?php foreach ($navItems as $slug => $label): ?>
            <li class="nav-item">
              <a class="nav-link<?= $active === $slug ? ' active' : '' ?>" href="<?= url($slug) ?>"<?= $active === $slug ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            </li>
          <?php endforeach; ?>
          <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
            <a class="btn btn-brand btn-sm px-3" href="<?= e($cta['href']) ?>" data-track="cta_click" data-track-label="nav"><?= e($cta['label']) ?></a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>
