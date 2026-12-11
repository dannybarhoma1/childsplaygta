<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    audit('logout', 'user', current_user()['id'] ?? null);
    logout();
}
redirect('/admin/login');
