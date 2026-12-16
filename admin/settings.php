<?php
require dirname(__DIR__) . '/includes/admin_init.php';
require_manager();

$text = [
    'site_name' => 120, 'site_tagline' => 120,
    'contact_email' => 190, 'contact_phone' => 40,
    'social_instagram' => 255, 'social_facebook' => 255, 'social_tiktok' => 255, 'social_youtube' => 255,
    'announcement_text' => 200, 'announcement_link' => 255,
    'admin_notify_email' => 190, 'mail_from_email' => 190, 'mail_from_name' => 120,
    'ga_measurement_id' => 30, 'meta_pixel_id' => 30, 'google_site_verification' => 200, 'bing_site_verification' => 200,
];
$errors = [];
if (admin_post()) {
    $vals = [];
    foreach ($text as $k => $max) {
        $vals[$k] = post_str($k, $max);
    }
    foreach (['contact_email', 'admin_notify_email', 'mail_from_email'] as $k) {
        if ($vals[$k] !== '' && !filter_var($vals[$k], FILTER_VALIDATE_EMAIL)) $errors[] = "“$k” is not a valid email.";
    }
    foreach (['social_instagram', 'social_facebook', 'social_tiktok', 'social_youtube'] as $k) {
        if ($vals[$k] !== '' && !preg_match('#^https://#', $vals[$k])) $errors[] = 'Social links must start with https://';
    }
    if ($vals['announcement_link'] !== '' && !preg_match('#^(/|https://)#', $vals['announcement_link'])) $errors[] = 'Announcement link must start with / or https://';
    if ($vals['ga_measurement_id'] !== '' && !preg_match('/^G-[A-Z0-9]+$/i', $vals['ga_measurement_id'])) $errors[] = 'Google Analytics ID should look like G-XXXXXXX.';
    if ($vals['meta_pixel_id'] !== '' && !ctype_digit($vals['meta_pixel_id'])) $errors[] = 'Meta Pixel ID should be numbers only.';
    foreach (['google_site_verification', 'bing_site_verification'] as $k) {
        // Accept either the bare code or the whole <meta ... content="CODE"> tag pasted from Google/Bing.
        if (preg_match('/content=["\']([^"\']+)["\']/', $vals[$k], $m)) $vals[$k] = $m[1];
        if ($vals[$k] !== '' && !preg_match('/^[A-Za-z0-9_\-]{10,100}$/', $vals[$k])) $errors[] = 'That verification code doesn’t look right. Paste just the code, or the whole meta tag.';
    }
    $ages = [];
    foreach (preg_split('/[\s,]+/', str_replace(['–', '—'], '-', post_str('age_groups', 500))) as $k) {
        if ($k === '') continue;
        if (!age_key_valid($k)) { $errors[] = "Age group “{$k}” isn’t valid. Use a range like 5-7, or 13+ for open-ended."; continue; }
        $ages[$k] = true;
    }
    if (!$ages) $errors[] = 'Enter at least one age group.';
    if (!$errors) {
        foreach ($vals as $k => $v) save_setting($k, $v);
        save_setting('announcement_enabled', !empty($_POST['announcement_enabled']) ? '1' : '0');
        save_setting('age_groups', implode(',', array_keys(age_sort($ages))));
        audit('settings_updated', 'settings');
        flash('success', 'Settings saved.');
        redirect('/admin/settings');
    }
}
$s = settings_all();
$v = fn($k) => e($_POST[$k] ?? ($s[$k] ?? ''));
$field = function ($k, $label, $help = '', $type = 'text', $col = 'col-md-6') use ($v) {
    return '<div class="' . $col . '"><label class="form-label" for="' . $k . '">' . e($label) . '</label><input class="form-control" type="' . $type . '" id="' . $k . '" name="' . $k . '" value="' . $v($k) . '">'
        . ($help ? '<div class="form-text">' . $help . '</div>' : '') . '</div>';
};
$admin = ['title' => 'Settings', 'nav' => 'settings'];
require APP_ROOT . '/includes/admin_header.php';
?>
<?php if ($errors): ?><div class="alert alert-danger"><?= implode('<br>', array_map('e', $errors)) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?>
<div class="row g-3">
  <div class="col-lg-6">
    <div class="card mb-3"><div class="card-header">Brand</div><div class="card-body row g-3">
      <?= $field('site_name', 'Business name') ?>
      <?= $field('site_tagline', 'Slogan') ?>
      <div class="col-12 form-text">All other words on the website are edited under <a href="/admin/content">Website text</a>.</div>
    </div></div>

    <div class="card mb-3"><div class="card-header">Registration form age groups</div><div class="card-body">
      <label class="form-label" for="age_groups">Age groups parents can choose</label>
      <input class="form-control" id="age_groups" name="age_groups" value="<?= e($_POST['age_groups'] ?? implode(', ', array_keys(age_groups()))) ?>">
      <div class="form-text">Comma-separated, e.g. <code>3-5, 6-8, 9-12</code>. Use <code>17+</code> for open-ended. Existing leads keep the group they chose and still appear in reports. Also update each program’s ages and “Lead age group” under Programs.</div>
    </div></div>

    <div class="card mb-3"><div class="card-header">Announcement banner</div><div class="card-body row g-3">
      <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="announcement_enabled" name="announcement_enabled" value="1"<?= ($s['announcement_enabled'] ?? '0') === '1' ? ' checked' : '' ?>><label class="form-check-label" for="announcement_enabled">Show banner</label></div></div>
      <?= $field('announcement_text', 'Banner text', '', 'text', 'col-12') ?>
      <?= $field('announcement_link', 'Banner link (optional)', 'e.g. /programs', 'text', 'col-12') ?>
    </div></div>

  </div>

  <div class="col-lg-6">
    <div class="card mb-3"><div class="card-header">Contact (public)</div><div class="card-body row g-3">
      <?= $field('contact_email', 'Business email', 'Shown publicly once set.', 'email') ?>
      <?= $field('contact_phone', 'Business phone', 'Shown publicly once set.') ?>
      <?= $field('social_instagram', 'Instagram URL', '', 'url') ?>
      <?= $field('social_facebook', 'Facebook URL', '', 'url') ?>
      <?= $field('social_tiktok', 'TikTok URL', '', 'url') ?>
      <?= $field('social_youtube', 'YouTube URL', '', 'url') ?>
    </div></div>

    <div class="card mb-3"><div class="card-header">Email</div><div class="card-body row g-3">
      <?= $field('admin_notify_email', 'Send new-lead alerts to', 'Leave blank to turn alerts off.', 'email', 'col-12') ?>
      <?= $field('mail_from_email', '“From” address', 'Use an address on your domain, e.g. hello@childsplaysports.com, so emails aren’t flagged as spam.', 'email') ?>
      <?= $field('mail_from_name', '“From” name') ?>
    </div></div>

    <div class="card mb-3"><div class="card-header">Analytics, ads &amp; search engines</div><div class="card-body row g-3">
      <?= $field('ga_measurement_id', 'Google Analytics 4 ID', 'G-XXXXXXX. Loads only after the visitor accepts cookies.') ?>
      <?= $field('meta_pixel_id', 'Meta Pixel ID', 'Numbers only. Loads only after consent.') ?>
      <?= $field('google_site_verification', 'Google Search Console verification', 'Paste the HTML tag (or just its code) from Search Console.', 'text', 'col-12') ?>
      <?= $field('bing_site_verification', 'Bing Webmaster verification (optional)', '', 'text', 'col-12') ?>
    </div></div>

  </div>
</div>
<button class="btn btn-brand btn-lg">Save settings</button>
</form>
<?php require APP_ROOT . '/includes/admin_footer.php';
