<?php
require __DIR__ . '/includes/bootstrap.php';

$allPrograms = array_merge(programs_public(false), programs_public(true));
$preselect = get_str('program', 80);
$submitted = isset($_GET['submitted']);
$old = $_SESSION['join_old'] ?? [];
$errors = $_SESSION['join_errors'] ?? [];
unset($_SESSION['join_old'], $_SESSION['join_errors']);

// Pre-select the age group when arriving from a program card.
if ($preselect && !isset($old['program'])) {
    $old['program'] = $preselect;
    foreach ($allPrograms as $p) {
        if ($p['slug'] === $preselect && $p['age_group'] && !isset($old['age_group'])) {
            $old['age_group'] = $p['age_group'];
        }
    }
}

$val = fn($k, $d = '') => e($old[$k] ?? $d);
$checked = fn($k, $v) => (isset($old[$k]) && (is_array($old[$k]) ? in_array($v, $old[$k], true) : $old[$k] === $v)) ? ' checked' : '';
$err = function ($k) use ($errors) {
    return isset($errors[$k]) ? '<div class="invalid-msg" role="alert">' . e($errors[$k]) . '</div>' : '';
};

$page = [
    'title' => t_raw('cta.primary'),
    'description' => t_raw('join.meta_description'),
    'path' => 'join',
    'nav' => 'join',
];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <?php require __DIR__ . '/includes/shapes.php'; ?>
  <div class="container position-relative">
    <span class="eyebrow"><?= t('join.eyebrow') ?></span>
    <h1><?= t('join.title') ?></h1>
    <p class="lead mt-3"><?= tp('join.text') ?></p>
  </div>
</section>

<section class="section section-grey">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">

        <div id="prioritySuccess" class="form-card success-panel<?= $submitted ? '' : ' d-none' ?>" role="status" aria-live="polite">
          <div class="success-icon" aria-hidden="true"><svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
          <h2 class="h2"><?= t('join.success_title') ?></h2>
          <p class="lead mt-3 mx-auto" style="max-width:520px"><?= tp('join.success_text') ?></p>
          <p class="text-muted-2">Don’t see the email? Check your spam or promotions folder.</p>
          <a class="btn btn-brand mt-2" href="<?= url('programs') ?>"><?= t('cta.secondary') ?></a>
        </div>

        <div id="priorityFormWrap" class="<?= $submitted ? 'd-none' : '' ?>">
          <form id="priorityForm" class="form-card" method="post" action="/api/leads/submit.php" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="ts" value="">
            <?php foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'referral_code', 'landing_page', 'referrer'] as $h): ?>
              <input type="hidden" name="<?= $h ?>" value="">
            <?php endforeach; ?>
            <div class="hp-field" aria-hidden="true">
              <label for="website">Leave this field empty</label>
              <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            </div>

            <div class="form-alert alert alert-danger d-none" role="alert"></div>
            <?php if ($errors): ?><div class="form-alert alert alert-danger" role="alert">Please check the highlighted fields.</div><?php endif; ?>

            <!-- 1. Parent -->
            <div class="form-section">
              <h2 class="form-section-title"><span class="n">1</span> <?= t('join.s1_title') ?></h2>
              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label" for="first_name">First name</label>
                  <input class="form-control" id="first_name" name="first_name" autocomplete="given-name" required maxlength="80" value="<?= $val('first_name') ?>">
                  <?= $err('first_name') ?>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="last_name">Last name</label>
                  <input class="form-control" id="last_name" name="last_name" autocomplete="family-name" required maxlength="80" value="<?= $val('last_name') ?>">
                  <?= $err('last_name') ?>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="email">Email</label>
                  <input class="form-control" type="email" id="email" name="email" autocomplete="email" inputmode="email" required maxlength="190" value="<?= $val('email') ?>">
                  <?= $err('email') ?>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="phone">Phone <span class="opt">(optional)</span></label>
                  <input class="form-control" type="tel" id="phone" name="phone" autocomplete="tel" inputmode="tel" maxlength="40" value="<?= $val('phone') ?>">
                  <?= $err('phone') ?>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="area">Neighbourhood or postal code <span class="opt">(first 3 characters)</span></label>
                  <input class="form-control" id="area" name="area" maxlength="60" placeholder="e.g. M4C or Scarborough" value="<?= $val('area') ?>">
                  <?= $err('area') ?>
                </div>
              </div>
            </div>

            <!-- 2. Player -->
            <div class="form-section">
              <h2 class="form-section-title"><span class="n">2</span> <?= t('join.s2_title') ?></h2>
              <p class="text-muted-2 small mt-n2"><?= t('join.s2_note') ?></p>
              <div class="row g-3 mb-4">
                <div class="col-sm-6">
                  <label class="form-label" for="child_first_name">Child’s first name</label>
                  <input class="form-control" id="child_first_name" name="child_first_name" required maxlength="80" value="<?= $val('child_first_name') ?>">
                  <?= $err('child_first_name') ?>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="child_birth_year">Year of birth</label>
                  <select class="form-select" id="child_birth_year" name="child_birth_year" required>
                    <option value="">Select</option>
                    <?php for ($y = (int) date('Y') - 2; $y >= (int) date('Y') - 14; $y--): ?>
                      <option value="<?= $y ?>"<?= ($old['child_birth_year'] ?? '') === (string) $y ? ' selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                  </select>
                  <?= $err('child_birth_year') ?>
                </div>
              </div>
              <fieldset class="mb-4" data-group>
                <legend class="form-label"><?= t('join.age_label') ?></legend>
                <div class="choice-grid">
                  <?php foreach (age_groups() as $k => $l): ?>
                    <label class="choice"><input type="radio" name="age_group" value="<?= e($k) ?>" required<?= $checked('age_group', $k) ?>><span><?= e($l) ?></span></label>
                  <?php endforeach; ?>
                </div>
                <?= $err('age_group') ?>
              </fieldset>
              <fieldset class="mb-4" data-group>
                <legend class="form-label"><?= t('join.exp_label') ?></legend>
                <div class="choice-grid">
                  <?php foreach (EXPERIENCE_LEVELS as $k => $l): ?>
                    <label class="choice"><input type="radio" name="experience_level" value="<?= e($k) ?>" required<?= $checked('experience_level', $k) ?>><span><?= e($l) ?></span></label>
                  <?php endforeach; ?>
                </div>
                <?= $err('experience_level') ?>
              </fieldset>
              <div>
                <label class="form-label" for="program"><?= t('join.program_label') ?></label>
                <select class="form-select" id="program" name="program">
                  <option value="">Not sure yet</option>
                  <?php foreach ($allPrograms as $p): ?>
                    <option value="<?= e($p['slug']) ?>"<?= ($old['program'] ?? '') === $p['slug'] ? ' selected' : '' ?>>
                      <?= e($p['name']) ?><?= $p['is_future'] ? ' (coming soon)' : (stripos($p['name'], 'ages') === false ? ' (ages ' . (int) $p['min_age'] . '–' . (int) $p['max_age'] . ')' : '') ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <?= $err('program') ?>
              </div>
            </div>

            <!-- 3. Emergency & health -->
            <div class="form-section">
              <h2 class="form-section-title"><span class="n">3</span> <?= t('join.s3_title') ?></h2>
              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label" for="emergency_name">Emergency contact name</label>
                  <input class="form-control" id="emergency_name" name="emergency_name" required maxlength="120" value="<?= $val('emergency_name') ?>">
                  <?= $err('emergency_name') ?>
                </div>
                <div class="col-sm-6">
                  <label class="form-label" for="emergency_phone">Emergency contact phone</label>
                  <input class="form-control" type="tel" id="emergency_phone" name="emergency_phone" required maxlength="40" value="<?= $val('emergency_phone') ?>">
                  <?= $err('emergency_phone') ?>
                </div>
                <div class="col-12">
                  <label class="form-label" for="medical_notes"><?= t('join.health_label') ?> <span class="opt">(optional)</span></label>
                  <textarea class="form-control" id="medical_notes" name="medical_notes" rows="2" maxlength="1000"><?= $val('medical_notes') ?></textarea>
                </div>
              </div>
            </div>

            <!-- 4. Waiver -->
            <div class="form-section">
              <h2 class="form-section-title"><span class="n">4</span> <?= t('waiver.title') ?></h2>
              <p class="text-muted-2 small"><?= tp('waiver.intro') ?></p>
              <div class="waiver-box" tabindex="0" aria-label="<?= t('waiver.title') ?>">
                <ol>
                  <?php for ($i = 1; $i <= 7; $i++): if (t_raw("waiver.s{$i}_title") === '' && t_raw("waiver.s{$i}_text") === '') continue; ?>
                    <li><strong><?= t("waiver.s{$i}_title") ?>.</strong> <?= tp("waiver.s{$i}_text") ?></li>
                  <?php endfor; ?>
                </ol>
              </div>
              <fieldset class="mt-3" data-group>
                <legend class="form-label">Acknowledgment of understanding</legend>
                <div class="choice-stack">
                  <label class="choice choice-wide"><input type="radio" name="waiver_consent" value="all" required<?= $checked('waiver_consent', 'all') ?>><span><?= t('waiver.consent_all') ?></span></label>
                  <label class="choice choice-wide"><input type="radio" name="waiver_consent" value="no_social" required<?= $checked('waiver_consent', 'no_social') ?>><span><?= t('waiver.consent_no_social') ?></span></label>
                </div>
                <?= $err('waiver_consent') ?>
              </fieldset>
            </div>

            <!-- 5. Final -->
            <div class="form-section">
              <h2 class="form-section-title"><span class="n">5</span> <?= t('join.s4_title') ?></h2>
              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label" for="heard_about"><?= t('join.heard_label') ?> <span class="opt">(optional)</span></label>
                  <select class="form-select" id="heard_about" name="heard_about">
                    <option value="">Select one</option>
                    <?php foreach (HEARD_ABOUT as $k => $l): ?>
                      <option value="<?= e($k) ?>"<?= ($old['heard_about'] ?? '') === $k ? ' selected' : '' ?>><?= e($l) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <?= $err('heard_about') ?>
                </div>
                <div class="col-sm-6 d-none" id="heardOtherWrap">
                  <label class="form-label" for="heard_about_other">Please tell us where</label>
                  <input class="form-control" id="heard_about_other" name="heard_about_other" maxlength="120" value="<?= $val('heard_about_other') ?>">
                </div>
                <div class="col-12">
                  <label class="form-label" for="comments"><?= t('join.comments_label') ?> <span class="opt">(optional)</span></label>
                  <textarea class="form-control" id="comments" name="comments" rows="3" maxlength="1000"><?= $val('comments') ?></textarea>
                </div>
                <div class="col-12">
                  <div class="consent-box">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="marketing_consent" name="marketing_consent" value="1"<?= !empty($old['marketing_consent']) ? ' checked' : '' ?>>
                      <label class="form-check-label" for="marketing_consent">
                        <strong>Optional:</strong> <?= t('join.consent_label') ?>
                      </label>
                    </div>
                  </div>
                  <p class="small text-muted-2 mt-3 mb-0"><?= t('join.small_print') ?> See our <a href="<?= url('privacy') ?>">privacy notice</a>.</p>
                </div>
              </div>
            </div>

            <div class="mt-4 pt-2">
              <button type="submit" class="btn btn-brand btn-lg w-100 w-sm-auto"><?= t('join.button') ?> <span class="arrow" aria-hidden="true">→</span></button>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-4">
        <aside class="aside-card">
          <span class="eyebrow"><?= t('join.side_eyebrow') ?></span>
          <h2 class="h3"><?= t('join.side_title') ?></h2>
          <ul>
            <?php foreach (t_lines('join.side_points') as $pt): ?><li><?= e($pt) ?></li><?php endforeach; ?>
          </ul>
        </aside>
      </div>
    </div>
  </div>
</section>

<?php
$page['scripts'] = [];
require __DIR__ . '/includes/footer.php';
