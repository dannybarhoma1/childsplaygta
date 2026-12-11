<?php
require __DIR__ . '/includes/bootstrap.php';
$email = setting('contact_email');
$phone = setting('contact_phone');
$subjectPre = get_str('subject', 80);
$sent = isset($_GET['sent']);
$cerr = $_SESSION['contact_errors'] ?? [];
$cold = $_SESSION['contact_old'] ?? [];
unset($_SESSION['contact_errors'], $_SESSION['contact_old']);

$page = [
    'title' => t_raw('nav.contact'),
    'description' => t_raw('contact.meta_description'),
    'path' => 'contact',
    'nav' => 'contact',
];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <?php require __DIR__ . '/includes/shapes.php'; ?>
  <div class="container position-relative">
    <span class="eyebrow"><?= t('contact.eyebrow') ?></span>
    <h1><?= t('contact.title') ?></h1>
    <p class="lead mt-3"><?= tp('contact.text') ?></p>
  </div>
</section>

<section class="section section-grey">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-7">
        <div id="contactSuccess" class="form-card success-panel<?= $sent ? '' : ' d-none' ?>" role="status" aria-live="polite">
          <div class="success-icon" aria-hidden="true"><svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
          <h2><?= t('contact.success_title') ?></h2>
          <p class="lead mt-3 mb-0"><?= tp('contact.success_text') ?></p>
        </div>
        <form id="contactForm" class="form-card<?= $sent ? ' d-none' : '' ?>" method="post" action="/api/contact/submit.php" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="ts" value="">
          <div class="hp-field" aria-hidden="true"><label for="c_website">Leave empty</label><input type="text" id="c_website" name="website" tabindex="-1" autocomplete="off"></div>
          <div class="form-alert alert alert-danger <?= $cerr ? '' : 'd-none' ?>" role="alert"><?= $cerr ? 'Please check the highlighted fields.' : '' ?></div>
          <div class="row g-3">
            <div class="col-sm-6">
              <label class="form-label" for="c_name">Your name</label>
              <input class="form-control" id="c_name" name="name" autocomplete="name" required maxlength="120" value="<?= e($cold['name'] ?? '') ?>">
              <?php if (isset($cerr['name'])): ?><div class="invalid-msg"><?= e($cerr['name']) ?></div><?php endif; ?>
            </div>
            <div class="col-sm-6">
              <label class="form-label" for="c_email">Email</label>
              <input class="form-control" type="email" id="c_email" name="email" autocomplete="email" required maxlength="190" value="<?= e($cold['email'] ?? '') ?>">
              <?php if (isset($cerr['email'])): ?><div class="invalid-msg"><?= e($cerr['email']) ?></div><?php endif; ?>
            </div>
            <div class="col-sm-6">
              <label class="form-label" for="c_phone">Phone <span class="opt">(optional)</span></label>
              <input class="form-control" type="tel" id="c_phone" name="phone" autocomplete="tel" maxlength="40" value="<?= e($cold['phone'] ?? '') ?>">
            </div>
            <div class="col-sm-6">
              <label class="form-label" for="c_subject">Subject <span class="opt">(optional)</span></label>
              <input class="form-control" id="c_subject" name="subject" maxlength="150" value="<?= e($cold['subject'] ?? $subjectPre) ?>">
            </div>
            <div class="col-12">
              <label class="form-label" for="c_message">Message</label>
              <textarea class="form-control" id="c_message" name="message" rows="6" required maxlength="3000"><?= e($cold['message'] ?? '') ?></textarea>
              <?php if (isset($cerr['message'])): ?><div class="invalid-msg"><?= e($cerr['message']) ?></div><?php endif; ?>
            </div>
            <div class="col-12">
              <p class="small text-muted-2"><?= t('contact.privacy_note') ?> See our <a href="<?= url('privacy') ?>">privacy notice</a>.</p>
              <button type="submit" class="btn btn-brand btn-lg">Send message <span class="arrow" aria-hidden="true">→</span></button>
            </div>
          </div>
        </form>
      </div>
      <div class="col-lg-5">
        <div class="info-tile">
          <h2 class="h3"><?= e(setting('site_name', 'Child’s Play GTA')) ?></h2>
          <p class="mb-3"><?= t('footer.area') ?></p>
          <?php if ($email !== ''): ?><p class="mb-2"><strong>Email:</strong> <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p><?php endif; ?>
          <?php if ($phone !== ''): ?><p class="mb-2"><strong>Phone:</strong> <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= e($phone) ?></a></p><?php endif; ?>
          <hr class="my-4">
          <h3 class="h4"><?= t('contact.side_title') ?></h3>
          <p><?= tp('contact.side_text') ?></p>
          <a class="btn btn-brand" href="<?= url('join') ?>"><?= t('cta.primary') ?></a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
