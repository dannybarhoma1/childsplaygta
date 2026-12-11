<?php
require_once __DIR__ . '/includes/bootstrap.php';
http_response_code(404);
$page = ['title' => 'Page not found', 'path' => '', 'noindex' => true, 'nav' => ''];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero" style="min-height:60vh">
  <?php require __DIR__ . '/includes/shapes.php'; ?>
  <div class="container position-relative">
    <span class="eyebrow">404</span>
    <h1>Oops! Wrong turn.</h1>
    <p class="lead mt-3">We couldn’t find that page.</p>
    <a class="btn btn-brand mt-3" href="<?= url() ?>">Back to home</a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php';
