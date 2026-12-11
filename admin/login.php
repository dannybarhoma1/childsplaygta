<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
if (!db_available()) {
    exit('Database connection failed. Check the DB_* secrets and that schema.sql has been imported.');
}
if ((int) q_val('SELECT COUNT(*) FROM users') === 0) {
    redirect('/admin/setup');
}
if (current_user()) {
    redirect('/admin/');
}
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $error = attempt_login(post_str('email', 190), (string) ($_POST['password'] ?? ''));
    if (!$error) {
        $to = $_SESSION['after_login'] ?? '/admin/';
        unset($_SESSION['after_login']);
        redirect(str_starts_with($to, '/admin') ? $to : '/admin/');
    }
}
$admin = ['title' => 'Sign in'];
require APP_ROOT . '/includes/admin_header.php';
?>
<div class="auth-card">
  <div class="auth-brand"><img src="<?= asset('images/favicon.svg') ?>" width="34" height="34" alt="">CHILD’S PLAY GTA</div>
  <?php if ($error): ?><div class="alert alert-danger py-2" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" autocomplete="username" required autofocus value="<?= e($_POST['email'] ?? '') ?>"></div>
    <div class="mb-4"><label class="form-label" for="password">Password</label><input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required></div>
    <button class="btn btn-brand w-100" type="submit">Sign in</button>
  </form>
</div>
<?php require APP_ROOT . '/includes/admin_footer.php';
