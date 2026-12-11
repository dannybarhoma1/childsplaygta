<?php
defined('CPG') or exit;
?>
<header class="admin-top">
  <button class="btn btn-sm btn-light d-lg-none" type="button" id="sideToggle" aria-controls="adminSide" aria-expanded="false">☰ Menu</button>
  <h1 class="admin-title"><?= e($admin['title'] ?? '') ?></h1>
  <div class="ms-auto d-flex align-items-center gap-2">
    <div class="dropdown">
      <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><?= e($me['name']) ?></button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="/admin/account">My account</a></li>
        <li><hr class="dropdown-divider"></li>
        <li>
          <form method="post" action="/admin/logout" class="m-0"><?= csrf_field() ?><button class="dropdown-item" type="submit">Sign out</button></form>
        </li>
      </ul>
    </div>
  </div>
</header>
