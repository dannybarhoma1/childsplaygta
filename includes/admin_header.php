<?php
/** Admin layout start. Expects $admin = ['title' => '', 'nav' => 'leads'] and a logged-in user. */
defined('CPG') or exit;
$admin = $admin ?? [];
$me = current_user();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
?><!doctype html>
<html lang="en-CA">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e(($admin['title'] ?? 'Admin') . ' · ' . setting('site_name', 'Child’s Play GTA') . ' Admin') ?></title>
<link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
<link href="<?= asset('vendor/fonts.css') ?>" rel="stylesheet">
<link href="<?= asset('vendor/bootstrap.min.css') ?>" rel="stylesheet">
<link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
</head>
<body class="admin">
<?php if ($me): ?>
<div class="admin-shell">
  <?php require APP_ROOT . '/includes/sidenav.php'; ?>
  <div class="admin-main">
    <?php require APP_ROOT . '/includes/topnav.php'; ?>
    <div class="admin-content">
      <?php foreach (flashes() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
          <?= e($f['message']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      <?php endforeach; ?>
<?php else: ?>
<div class="auth-shell">
<?php endif; ?>
