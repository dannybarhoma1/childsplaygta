<?php
defined('CPG') or exit;
$cta = primary_cta();
?>
<section class="cta-band" aria-labelledby="ctaBandTitle">
  <div class="container position-relative" style="z-index:1">
    <div class="row align-items-end g-4">
      <div class="col-lg-7">
        <h2 id="ctaBandTitle"><?= t('cta_band.title') ?></h2>
        <p class="mb-0 mt-3"><?= tp('cta_band.text') ?></p>
      </div>
      <div class="col-lg-5 text-lg-end">
        <a class="btn btn-white btn-lg" href="<?= e($cta['href']) ?>" data-track="cta_click" data-track-label="cta_band"><?= e($cta['label']) ?> <span class="arrow" aria-hidden="true">→</span></a>
      </div>
    </div>
  </div>
</section>
