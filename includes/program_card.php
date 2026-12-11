<?php
/** Renders one program card. Expects $p (programs row) and optional $compact (bool). */
defined('CPG') or exit;
$compact = $compact ?? false;
$price = program_price_label($p);
$status = $p['registration_status'] ?: 'interest';
$statusLabel = REGISTRATION_STATUSES[$status] ?? REGISTRATION_STATUSES['interest'];
$objectives = lines($p['objectives']);
if ($compact) {
    $objectives = array_slice($objectives, 0, 5);
}
$external = !empty($p['register_url']) && preg_match('#^https?://#', $p['register_url']);
$ctaHref = $external ? $p['register_url'] : url('join') . '?program=' . rawurlencode($p['slug']);
?>
<article class="program-card" data-program-view="<?= e($p['slug']) ?>" aria-labelledby="prog-<?= e($p['slug']) ?>">
  <div class="pc-head">
    <div class="pc-age">Ages <?= (int) $p['min_age'] ?>–<?= (int) $p['max_age'] ?></div>
    <h3 id="prog-<?= e($p['slug']) ?>"><?= e($p['name']) ?></h3>
    <?php if ($p['tagline']): ?><p class="pc-tagline"><?= e($p['tagline']) ?></p><?php endif; ?>
  </div>
  <div class="pc-body">
    <?php if (!$compact && $p['description']): ?><p class="text-muted-2"><?= nl2br(e($p['description'])) ?></p><?php endif; ?>
    <dl class="pc-facts">
      <?php if ($p['session_minutes']): ?><div><dt>Session</dt><dd><?= (int) $p['session_minutes'] ?> minutes</dd></div><?php endif; ?>
      <?php if ($p['num_sessions']): ?><div><dt>Program</dt><dd><?= (int) $p['num_sessions'] ?> weeks<?= $p['frequency'] ? ' · ' . e(mb_strtolower($p['frequency'])) : '' ?></dd></div><?php endif; ?>
      <?php if ($p['max_capacity']): ?><div><dt>Group size</dt><dd>Max <?= (int) $p['max_capacity'] ?> kids</dd></div><?php endif; ?>
      <?php if ($p['skill_level']): ?><div><dt>Level</dt><dd><?= e($p['skill_level']) ?></dd></div><?php endif; ?>
      <?php if (!$compact): ?>
        <div><dt>Price</dt><dd><?= $price ?: '<span class="pending-note">' . t('programs.price_tba') . '</span>' ?></dd></div>
        <div><dt>Schedule</dt><dd><?= !empty($p['schedule_published']) && $p['schedule_text'] ? e($p['schedule_text']) : '<span class="pending-note">' . t('programs.schedule_tba') . '</span>' ?></dd></div>
        <?php if (!empty($p['location_text'])): ?><div><dt>Location</dt><dd><?= e($p['location_text']) ?></dd></div><?php endif; ?>
        <?php if (!empty($p['schedule_published']) && $p['start_date']): ?>
          <div><dt>Starts</dt><dd><?= e(fmt_date($p['start_date'])) ?></dd></div>
        <?php endif; ?>
      <?php endif; ?>
    </dl>
    <?php if ($objectives): ?>
      <h4 class="mb-3"><?= t('programs.card_focus') ?></h4>
      <ul class="pc-list">
        <?php foreach ($objectives as $o): ?><li><?= e($o) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <div class="mt-auto d-flex flex-wrap gap-3 align-items-center justify-content-between">
      <span class="availability is-<?= e($status) ?>"><?= e($statusLabel) ?></span>
      <a class="btn btn-brand btn-sm" href="<?= e($ctaHref) ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?> data-track="cta_click" data-track-label="program_<?= e($p['slug']) ?>"><?= t('programs.card_button') ?> <span class="arrow" aria-hidden="true">→</span></a>
    </div>
  </div>
</article>
