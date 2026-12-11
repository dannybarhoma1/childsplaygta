<?php
require __DIR__ . '/includes/bootstrap.php';
$faqs = faqs_public();

$schema = [];
$answered = array_filter($faqs, fn($f) => !$f['is_pending']);
if ($answered) {
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_values(array_map(fn($f) => [
            '@type' => 'Question',
            'name' => $f['question'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
        ], $answered)),
    ];
}

$page = [
    'title' => t_raw('nav.faq'),
    'description' => t_raw('faq.meta_description'),
    'path' => 'faq',
    'nav' => 'faq',
    'schema' => $schema,
];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <?php require __DIR__ . '/includes/shapes.php'; ?>
  <div class="container position-relative">
    <span class="eyebrow"><?= t('faq.eyebrow') ?></span>
    <h1><?= t('faq.title') ?></h1>
    <p class="lead mt-3"><?= tp('faq.text') ?> <a href="<?= url('contact') ?>"><?= t('nav.contact') ?> →</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <?php if (array_filter($faqs, fn($f) => $f['is_pending'])): ?>
          <p class="notice-panel mb-5">Answers marked <span class="pending-badge ms-0">Coming soon</span> are still being finalized.</p>
        <?php endif; ?>
        <div class="accordion faq" id="faqAll">
          <?php foreach ($faqs as $i => $f): ?>
            <div class="accordion-item">
              <h2 class="accordion-header m-0">
                <button class="accordion-button<?= $i ? ' collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#fq<?= $i ?>" aria-expanded="<?= $i ? 'false' : 'true' ?>" aria-controls="fq<?= $i ?>">
                  <?= e($f['question']) ?><?php if ($f['is_pending']): ?><span class="pending-badge">Coming soon</span><?php endif; ?>
                </button>
              </h2>
              <div id="fq<?= $i ?>" class="accordion-collapse collapse<?= $i ? '' : ' show' ?>">
                <div class="accordion-body"><?= nl2br(e($f['answer'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (!$faqs): ?><p>Questions? <a href="<?= url('contact') ?>">Contact us</a> with any questions.</p><?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/cta_band.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
