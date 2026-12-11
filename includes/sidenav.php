<?php
defined('CPG') or exit;
$navActive = $admin['nav'] ?? '';
$newMsgs = 0;
$dueFollowups = 0;
try {
    $newMsgs = (int) q_val('SELECT COUNT(*) FROM contact_messages WHERE status = "new"');
    $dueFollowups = (int) q_val('SELECT COUNT(*) FROM leads WHERE follow_up_date IS NOT NULL AND follow_up_date <= CURDATE() AND status NOT IN ("registered","not_interested")');
} catch (Throwable $e) {
}
$groups = [
    'Overview' => [
        'dashboard' => ['Dashboard', '/admin/'],
    ],
    'Families' => [
        'leads'     => ['Registrations', '/admin/leads', $dueFollowups ? $dueFollowups . ' due' : null],
        'messages'  => ['Messages', '/admin/messages', $newMsgs ?: null],
    ],
    'Website' => [
        'programs' => ['Programs', '/admin/programs'],
        'content'  => ['Website text', '/admin/content'],
        'faqs'     => ['FAQ', '/admin/faqs'],
        'settings' => ['Settings', '/admin/settings'],
        'users'    => ['Users', '/admin/users'],
    ],
];
?>
<aside class="admin-side" id="adminSide">
  <a class="side-brand" href="/admin/">
    <img src="<?= asset('images/favicon.svg') ?>" width="30" height="30" alt="">
    <span>CHILD’S PLAY <small>Admin</small></span>
  </a>
  <nav aria-label="Admin">
    <?php foreach ($groups as $g => $items): ?>
      <div class="side-group"><?= e($g) ?></div>
      <?php foreach ($items as $key => $item):
        if ($key === 'users' && !can_manage()) continue; ?>
        <a class="side-link<?= $navActive === $key ? ' active' : '' ?>" href="<?= e($item[1]) ?>"<?= $navActive === $key ? ' aria-current="page"' : '' ?>>
          <?= e($item[0]) ?>
          <?php if (!empty($item[2])): ?><span class="side-badge"><?= e((string) $item[2]) ?></span><?php endif; ?>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <a class="side-link mt-auto" href="/" target="_blank" rel="noopener">View website ↗</a>
</aside>
