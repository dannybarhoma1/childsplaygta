<?php
require dirname(__DIR__) . '/includes/admin_init.php';
require_manager();
if (admin_post()) {
    $a = $_POST['action'] ?? '';
    if ($a === 'add') {
        $name = post_str('name', 100);
        $email = mb_strtolower(post_str('email', 190));
        $pass = (string) ($_POST['password'] ?? '');
        $role = (int) q_val('SELECT id FROM roles WHERE slug = ? AND slug <> "owner"', [$_POST['role'] ?? '']);
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$role) {
            flash('danger', 'Name, valid email and role are required.');
        } elseif ($p = password_problem($pass)) {
            flash('danger', $p);
        } elseif (q_val('SELECT id FROM users WHERE email = ?', [$email])) {
            flash('danger', 'A user with that email already exists.');
        } else {
            q('INSERT INTO users (role_id, name, email, password_hash) VALUES (?,?,?,?)', [$role, $name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            audit('user_created', 'user', (int) db()->lastInsertId());
            flash('success', 'User added. Share the password with them securely; they can change it under My account.');
        }
    } elseif ($a === 'toggle') {
        $uid = input_int('id');
        $u = q_one('SELECT u.*, r.slug role FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?', [$uid]);
        if ($u && $u['role'] !== 'owner' && (int) $uid !== (int) $me['id']) {
            q('UPDATE users SET is_active = 1 - is_active WHERE id = ?', [$uid]);
            audit($u['is_active'] ? 'user_deactivated' : 'user_activated', 'user', $uid);
            flash('success', 'User updated.');
        }
    }
    redirect('/admin/users');
}
$users = q_all('SELECT u.*, r.name role_name, r.slug role FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.id');
$admin = ['title' => 'Users', 'nav' => 'users'];
require APP_ROOT . '/includes/admin_header.php';
?>
<div class="row g-3">
  <div class="col-lg-8"><div class="card"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Last login</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($users as $u): ?>
      <tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role_name']) ?></td><td class="small"><?= e(fmt_date($u['last_login_at'], 'M j, g:i a')) ?></td>
        <td><?= $u['is_active'] ? 'Active' : '<span class="text-muted">Disabled</span>' ?></td>
        <td><?php if ($u['role'] !== 'owner' && (int) $u['id'] !== (int) $me['id']): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= (int) $u['id'] ?>"><button class="btn btn-sm btn-light"><?= $u['is_active'] ? 'Disable' : 'Enable' ?></button></form><?php endif; ?></td></tr>
    <?php endforeach; ?></tbody></table></div></div>
    <p class="small text-muted mt-2"><strong>Administrators</strong> can change settings, programs and website text, and delete records. <strong>Staff</strong> can view and work leads, notes and messages only.</p>
  </div>
  <div class="col-lg-4"><div class="card"><div class="card-header">Add user</div><div class="card-body">
    <form method="post" autocomplete="off"><?= csrf_field() ?><input type="hidden" name="action" value="add">
      <div class="mb-2"><label class="form-label" for="u_name">Name</label><input class="form-control" id="u_name" name="name" required></div>
      <div class="mb-2"><label class="form-label" for="u_email">Email</label><input class="form-control" type="email" id="u_email" name="email" required></div>
      <div class="mb-2"><label class="form-label" for="u_role">Role</label><select class="form-select" id="u_role" name="role"><option value="staff">Staff</option><option value="admin">Administrator</option></select></div>
      <div class="mb-3"><label class="form-label" for="u_pass">Temporary password</label><input class="form-control" type="text" id="u_pass" name="password" minlength="12" required autocomplete="new-password"></div>
      <button class="btn btn-brand w-100">Add user</button>
    </form>
  </div></div></div>
</div>
<?php require APP_ROOT . '/includes/admin_footer.php';
