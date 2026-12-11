<?php
require __DIR__ . '/includes/bootstrap.php';

$programs = programs_public(false);
$future = programs_public(true);

$offers = [];
foreach ($programs as $p) {
    $course = [
        '@type' => 'Course',
        'name' => $p['name'],
        'description' => $p['description'],
        'provider' => ['@type' => 'Organization', 'name' => setting('site_name', 'Child’s Play GTA'), 'url' => abs_url()],
        'educationalLevel' => 'Ages ' . $p['min_age'] . '–' . $p['max_age'],
    ];
    if (!empty($p['price_published']) && $p['price_cents'] !== null) {
        $course['offers'] = ['@type' => 'Offer', 'price' => number_format(((int) ($p['promo_price_cents'] ?? $p['price_cents'])) / 100, 2, '.', ''), 'priceCurrency' => 'CAD', 'category' => 'Paid'];
    }
    $offers[] = $course;
}

$page = [
    'title' => t_raw('nav.programs'),
    'description' => t_raw('programs.meta_description'),
    'path' => 'programs',
    'nav' => 'programs',
    'schema' => $offers ? ['@context' => 'https://schema.org', '@graph' => $offers] : [],
];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <?php require __DIR__ . '/includes/shapes.php'; ?>
  <div class="container position-relative">
    <span class="eyebrow"><?= t('programs.eyebrow') ?></span>
    <h1><?= t('programs.title') ?></h1>
    <p class="lead mt-3"><?= tp('programs.text') ?></p>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <?php if ($programs): ?>
      <div class="row g-4">
        <?php foreach ($programs as $p): ?>
          <div class="col-lg-6 reveal">
            <?php $compact = false; require __DIR__ . '/includes/program_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="notice-panel"><?= tp('programs.empty') ?> <a href="<?= url('contact') ?>"><?= t('nav.contact') ?> →</a></p>
    <?php endif; ?>
  </div>
</section>

<?php if ($future): ?>
<section class="section" aria-labelledby="futureTitle">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= t('programs.future_eyebrow') ?></span>
      <h2 id="futureTitle"><?= t('programs.future_title') ?></h2>
      <p class="lead mb-0"><?= tp('programs.future_text') ?></p>
    </div>
    <div class="row g-3">
      <?php foreach ($future as $f): ?>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="future-chip">
            <div><strong><?= e($f['name']) ?></strong><?php if ($f['description']): ?><div class="small text-muted-2"><?= e($f['description']) ?></div><?php endif; ?></div>
            <a href="<?= url('join') ?>?program=<?= e(rawurlencode($f['slug'])) ?>">I’m interested →</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/cta_band.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
