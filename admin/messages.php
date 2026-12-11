<?php
require dirname(__DIR__) . '/includes/admin_init.php';
const MSG_STATUSES = ['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'];
if (admin_post()) {
    $mid = input_int('id');
    $st = $_POST['status'] ?? '';
    if (($_POST['action'] ?? '') === 'delete') {
        require_manager();
        q('DELETE FROM contact_messages WHERE id = ?', [$mid]);
        audit('message_deleted', 'contact_message', $mid);
    } elseif (isset(MSG_STATUSES[$st])) {
        q('UPDATE contact_messages SET status = ? WHERE id = ?', [$st, $mid]);
    }
    redirect('/admin/messages' . (isset($_GET['all']) ? '?all=1' : ''));
}
$showAll = isset($_GET['all']);
$rows = q_all('SELECT * FROM contact_messages ' . ($showAll ? '' : 'WHERE status <> "archived" ') . 'ORDER BY id DESC LIMIT 200');
$admin = ['title' => 'Messages', 'nav' => 'messages'];
require APP_ROOT . '/includes/admin_header.php';
?>
<div class="mb-3"><a href="/admin/messages<?= $showAll ? '' : '?all=1' ?>" class="small"><?= $showAll ? 'Hide archived' : 'Show archived' ?></a></div>
<?php foreach ($rows as $m): ?>
  <div class="card mb-3" id="m<?= (int) $m['id'] ?>">
    <div class="card-header">
      <span><?= e($m['name']) ?> · <a href="mailto:<?= e($m['email']) ?>?subject=<?= e(rawurlencode('Re: ' . ($m['subject'] ?: 'Your message to ' . setting('site_name', 'Child’s Play GTA')))) ?>"><?= e($m['email']) ?></a><?= $m['phone'] ? ' · ' . e($m['phone']) : '' ?></span>
      <span class="d-flex align-items-center gap-2">
        <small class="text-muted"><?= e(fmt_date($m['created_at'], 'M j, g:i a')) ?></small>
        <form method="post" class="d-flex gap-1"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
          <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Message status">
            <?php foreach (MSG_STATUSES as $k => $l): ?><option value="<?= $k ?>"<?= $m['status'] === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?>
          </select>
        </form>
      </span>
    </div>
    <div class="card-body">
      <?php if ($m['subject']): ?><strong class="d-block mb-1"><?= e($m['subject']) ?></strong><?php endif; ?>
      <div><?= nl2br(e($m['message'])) ?></div>
      <?php if (can_manage()): ?>
        <form method="post" class="mt-2" data-confirm="Delete this message?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $m['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-link text-danger p-0">Delete</button></form>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="card"><div class="empty">No messages.</div></div><?php endif; ?>
<?php require APP_ROOT . '/includes/admin_footer.php';
