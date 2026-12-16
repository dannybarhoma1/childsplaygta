<?php
require __DIR__ . '/includes/bootstrap.php';

$programs = programs_public(false);
$faqs = array_slice(faqs_public(), 0, 6);
$cta = primary_cta();
$cta2 = secondary_cta();

$page = [
    'title' => '',
    'description' => t_raw('home.meta_description'),
    'path' => '',
    'nav' => 'home',
    'schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => setting('site_name', 'Child’s Play GTA'),
        'url' => abs_url(),
        'logo' => abs_url('assets/images/logo.png'),
        'areaServed' => ['@type' => 'Place', 'name' => 'Greater Toronto Area, Ontario'],
        'slogan' => setting('site_tagline'),
    ],
];
require __DIR__ . '/includes/header.php';
?>

<!-- ============ HERO ============ -->
<section class="hero" aria-labelledby="heroTitle">
  <?php require __DIR__ . '/includes/shapes.php'; ?>
  <div class="container position-relative">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <?php if (t_raw('home.hero_badge') !== ''): ?>
          <div class="status-pill"><span class="dot" aria-hidden="true"></span> <?= t('home.hero_badge') ?></div>
        <?php endif; ?>
        <h1 id="heroTitle"><?= t('home.hero_title') ?> <span class="accent"><?= t('home.hero_accent') ?></span></h1>
        <p class="lead mt-4"><?= tp('home.hero_text') ?></p>
        <div class="d-flex flex-wrap gap-3 mt-4 pt-2">
          <a class="btn btn-brand btn-lg" href="<?= e($cta['href']) ?>" data-track="cta_click" data-track-label="hero"><?= e($cta['label']) ?> <span class="arrow" aria-hidden="true">→</span></a>
          <a class="btn btn-outline-brand btn-lg" href="<?= e($cta2['href']) ?>"><?= e($cta2['label']) ?></a>
        </div>
      </div>
      <?php if (is_file(APP_ROOT . '/assets/images/hero-kids-1200.jpg')): ?>
      <div class="col-lg-6">
        <figure class="hero-photo mb-0">
          <picture>
            <source type="image/webp" srcset="<?= asset('images/hero-kids-700.webp') ?> 700w, <?= asset('images/hero-kids-1200.webp') ?> 1200w" sizes="(min-width: 992px) 50vw, 100vw">
            <img src="<?= asset('images/hero-kids-1200.jpg') ?>" srcset="<?= asset('images/hero-kids-700.jpg') ?> 700w, <?= asset('images/hero-kids-1200.jpg') ?> 1200w" sizes="(min-width: 992px) 50vw, 100vw"
                 width="1200" height="747" alt="Young kids lining up on an indoor basketball court with their coach" fetchpriority="high">
          </picture>
          <?php if (is_file(APP_ROOT . '/assets/images/logo.png')): ?>
            <img class="hero-photo-badge" src="<?= asset('images/logo.png') ?>" alt="" width="254" height="254">
          <?php endif; ?>
        </figure>
      </div>
      <?php endif; ?>
    </div>

    <div class="row stat-strip g-4">
      <?php for ($i = 1; $i <= 4; $i++): if (t_raw("home.stat{$i}_num") === '') continue; ?>
        <div class="col-6 col-md-3"><div class="stat-num"><?= t("home.stat{$i}_num") ?></div><div class="stat-label"><?= t("home.stat{$i}_label") ?></div></div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- ============ INTRO ============ -->
<section class="section" aria-labelledby="introTitle">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <span class="eyebrow"><?= t('home.intro_eyebrow') ?></span>
        <h2 id="introTitle"><?= t('home.intro_title') ?></h2>
      </div>
      <div class="col-lg-6 reveal">
        <p class="lead"><?= tp('home.intro_lead') ?></p>
        <p class="text-muted-2 mb-0"><?= tp('home.intro_text') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ============ PROGRAMS ============ -->
<section class="section section-soft" aria-labelledby="programsTitle">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= t('home.programs_eyebrow') ?></span>
      <h2 id="programsTitle"><?= t('home.programs_title') ?></h2>
      <p class="lead mb-0"><?= tp('home.programs_text') ?></p>
    </div>
    <?php if ($programs): ?>
      <div class="row g-4">
        <?php foreach ($programs as $p): ?>
          <div class="col-md-6 col-lg-<?= count($programs) <= 2 ? 6 : 4 ?> reveal"><?php $compact = true; require __DIR__ . '/includes/program_card.php'; ?></div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="notice-panel"><?= tp('programs.empty') ?></p>
    <?php endif; ?>
    <div class="mt-4 reveal"><a class="fw-bold" href="<?= url('programs') ?>"><?= t('home.programs_link') ?></a></div>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="section section-brand" aria-labelledby="whyTitle">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= t('home.why_eyebrow') ?></span>
      <h2 id="whyTitle"><?= t('home.why_title') ?></h2>
    </div>
    <div class="row g-4">
      <?php for ($i = 1; $i <= 6; $i++): if (t_raw("home.why{$i}_title") === '') continue; ?>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="feature">
            <div class="feature-num"><?= sprintf('%02d', $i) ?></div>
            <h3><?= t("home.why{$i}_title") ?></h3>
            <p><?= tp("home.why{$i}_text") ?></p>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section class="section" aria-labelledby="howTitle">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= t('home.steps_eyebrow') ?></span>
      <h2 id="howTitle"><?= t('home.steps_title') ?></h2>
    </div>
    <div class="row g-5 steps">
      <?php for ($i = 1; $i <= 4; $i++): if (t_raw("home.step{$i}_title") === '') continue; ?>
        <div class="col-md-6 col-lg-3 step reveal"><h3><?= t("home.step{$i}_title") ?></h3><p><?= tp("home.step{$i}_text") ?></p></div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<?php if ($faqs): ?>
<section class="section section-soft" aria-labelledby="faqTitle">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4 reveal">
        <span class="eyebrow"><?= t('home.faq_eyebrow') ?></span>
        <h2 id="faqTitle"><?= t('home.faq_title') ?></h2>
        <a class="fw-bold" href="<?= url('faq') ?>"><?= t('home.faq_link') ?></a>
      </div>
      <div class="col-lg-8 reveal">
        <div class="accordion faq" id="faqHome">
          <?php foreach ($faqs as $i => $f): ?>
            <div class="accordion-item">
              <h3 class="accordion-header m-0">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fh<?= $i ?>" aria-expanded="false" aria-controls="fh<?= $i ?>">
                  <?= e($f['question']) ?><?php if ($f['is_pending']): ?><span class="pending-badge">Coming soon</span><?php endif; ?>
                </button>
              </h3>
              <div id="fh<?= $i ?>" class="accordion-collapse collapse" data-bs-parent="#faqHome">
                <div class="accordion-body"><?= nl2br(e($f['answer'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/cta_band.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
