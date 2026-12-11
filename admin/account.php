<?php
require dirname(__DIR__) . '/includes/admin_init.php';
if (admin_post()) {
    $row = q_one('SELECT password_hash FROM users WHERE id = ?', [$me['id']]);
    $new = (string) ($_POST['new_password'] ?? '');
    if (!password_verify((string) ($_POST['current_password'] ?? ''), $row['password_hash'])) {
        flash('danger', 'Current password is incorrect.');
    } elseif ($p = password_problem($new)) {
        flash('danger', $p);
    } elseif ($new !== ($_POST['confirm_password'] ?? '')) {
        flash('danger', 'New passwords don’t match.');
    } else {
        q('UPDATE users SET password_hash = ? WHERE id = ?', [password_hash($new, PASSWORD_DEFAULT), $me['id']]);
        session_regenerate_id(true);
        audit('password_changed', 'user', (int) $me['id']);
        flash('success', 'Password changed.');
    }
    redirect('/admin/account');
}
$admin = ['title' => 'My account', 'nav' => ''];
require APP_ROOT . '/includes/admin_header.php';
?>
<div class="card" style="max-width:480px"><div class="card-header">Change password</div><div class="card-body">
  <p class="small text-muted">Signed in as <?= e($me['email']) ?> (<?= e($me['role']) ?>).</p>
  <form method="post"><?= csrf_field() ?>
    <div class="mb-2"><label class="form-label" for="cp">Current password</label><input class="form-control" type="password" id="cp" name="current_password" autocomplete="current-password" required></div>
    <div class="mb-2"><label class="form-label" for="np">New password</label><input class="form-control" type="password" id="np" name="new_password" minlength="12" autocomplete="new-password" required></div>
    <div class="mb-3"><label class="form-label" for="cf">Confirm new password</label><input class="form-control" type="password" id="cf" name="confirm_password" minlength="12" autocomplete="new-password" required></div>
    <button class="btn btn-brand">Change password</button>
  </form>
</div></div>
<?php require APP_ROOT . '/includes/admin_footer.php';
