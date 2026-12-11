<?php
/** Shared layout for legal pages. Expects $legal = ['title','eyebrow','intro','html'] */
defined('CPG') or exit;
require APP_ROOT . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container position-relative">
    <span class="eyebrow"><?= e($legal['eyebrow']) ?></span>
    <h1><?= e($legal['title']) ?></h1>
    <p class="lead mt-3"><?= e($legal['intro']) ?></p>
  </div>
</section>
<section class="section">
  <div class="container"><div class="prose"><?= $legal['html'] ?></div></div>
</section>
<?php require APP_ROOT . '/includes/footer.php';
