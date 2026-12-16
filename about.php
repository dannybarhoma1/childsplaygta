<?php
require __DIR__ . '/includes/bootstrap.php';
$page = [
    'title' => t_raw('nav.about'),
    'description' => t_raw('about.meta_description'),
    'path' => 'about',
    'nav' => 'about',
];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <?php require __DIR__ . '/includes/shapes.php'; ?>
  <div class="container position-relative">
    <span class="eyebrow"><?= t('about.eyebrow') ?></span>
    <h1><?= t('about.title') ?></h1>
    <p class="lead mt-3"><?= tp('about.text') ?></p>
  </div>
</section>

<section class="section section-coach">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <span class="eyebrow"><?= t('about.s1_eyebrow') ?></span>
        <h2><?= t('about.s1_title') ?></h2>
        <?php if (is_file(APP_ROOT . '/assets/images/coach-fady-900.jpg')): ?>
          <figure class="coach-photo mt-4 mb-0">
            <picture>
              <source type="image/webp" srcset="<?= asset('images/coach-fady-600.webp') ?> 600w, <?= asset('images/coach-fady-900.webp') ?> 900w" sizes="(min-width: 992px) 460px, 100vw">
              <img src="<?= asset('images/coach-fady-900.jpg') ?>" srcset="<?= asset('images/coach-fady-600.jpg') ?> 600w, <?= asset('images/coach-fady-900.jpg') ?> 900w" sizes="(min-width: 992px) 460px, 100vw"
                   width="900" height="1125" alt="Coach Fady Youwakim running a session with a group of young kids" loading="lazy">
            </picture>
            <span class="coach-tag"><?= t('about.photo_tag') ?></span>
          </figure>
        <?php endif; ?>
      </div>
      <div class="col-lg-6 reveal">
        <p class="lead"><?= tp('about.s1_lead') ?></p>
        <p class="text-muted-2"><?= tp('about.s1_text') ?></p>
      </div>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= t('about.values_eyebrow') ?></span>
      <h2><?= t('about.values_title') ?></h2>
    </div>
    <div class="row g-4">
      <?php for ($i = 1; $i <= 4; $i++): if (t_raw("about.v{$i}_title") === '') continue; ?>
        <div class="col-md-6 col-lg-3 reveal"><div class="info-tile"><h3><?= t("about.v{$i}_title") ?></h3><p><?= tp("about.v{$i}_text") ?></p></div></div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<section class="section section-quote">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <p class="big-quote mb-0"><?= t('about.quote') ?> <span class="accent"><?= t('about.quote_accent') ?></span></p>
      </div>
      <div class="col-lg-6 reveal">
        <p class="lead mb-0"><?= tp('about.quote_text') ?></p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/cta_band.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
