<?php
/** One-time setup: creates the first owner account. Disabled once any user exists. */
require dirname(__DIR__) . '/includes/bootstrap.php';
if (!db_available()) {
    exit('Database connection failed. Import database/schema.sql and check the DB_* secrets first.');
}
if ((int) q_val('SELECT COUNT(*) FROM users') > 0) {
    redirect('/admin/login');
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $key = (string) ($_POST['setup_key'] ?? '');
    $name = post_str('name', 100);
    $email = mb_strtolower(post_str('email', 190));
    $pass = (string) ($_POST['password'] ?? '');
    if (!rate_limit('setup', 5, 900)) {
        $error = 'Too many attempts. Wait 15 minutes.';
    } elseif (config('setup_key') === '' || !hash_equals((string) config('setup_key'), $key)) {
        $error = 'Setup key is incorrect.';
    } elseif ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter your name and a valid email.';
    } elseif ($p = password_problem($pass)) {
        $error = $p;
    } else {
        $roleId = (int) q_val('SELECT id FROM roles WHERE slug = "owner"');
        q('INSERT INTO users (role_id, name, email, password_hash) VALUES (?,?,?,?)', [$roleId, $name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        $uid = (int) db()->lastInsertId();
        session_regenerate_id(true);
        $_SESSION['uid'] = $uid;
        $_SESSION['last_seen'] = time();
        audit('setup_owner_created', 'user', $uid);
        flash('success', 'Welcome! Your owner account is ready. Next: add your notification email in Settings.');
        redirect('/admin/');
    }
}
$admin = ['title' => 'Setup'];
require APP_ROOT . '/includes/admin_header.php';
?>
<div class="auth-card">
  <div class="auth-brand"><img src="<?= asset('images/favicon.svg') ?>" width="34" height="34" alt="">CHILD’S PLAY GTA</div>
  <h2 class="h5 mb-1">Create the owner account</h2>
  <p class="text-muted small">One-time setup. This page disables itself once an account exists.</p>
  <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
  <form method="post" autocomplete="off">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="setup_key">Setup key</label><input class="form-control" type="password" id="setup_key" name="setup_key" required><div class="form-text">The SETUP_KEY secret you added in GitHub.</div></div>
    <div class="mb-3"><label class="form-label" for="name">Your name</label><input class="form-control" id="name" name="name" required value="<?= e($_POST['name'] ?? '') ?>"></div>
    <div class="mb-3"><label class="form-label" for="email">Email (your login)</label><input class="form-control" type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
    <div class="mb-4"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" minlength="12" required autocomplete="new-password"><div class="form-text">At least 12 characters.</div></div>
    <button class="btn btn-brand w-100" type="submit">Create account</button>
  </form>
</div>
<?php require APP_ROOT . '/includes/admin_footer.php';
