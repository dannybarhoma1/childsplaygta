<?php
require dirname(__DIR__) . '/includes/admin_init.php';
if (admin_post()) {
    require_manager();
    $a = $_POST['action'] ?? '';
    $fid = input_int('id');
    if ($a === 'delete' && $fid) {
        q('DELETE FROM faqs WHERE id = ?', [$fid]);
        audit('faq_deleted', 'faq', $fid);
        flash('success', 'Question deleted.');
    } else {
        $qn = post_str('question', 255);
        $an = post_str('answer', 5000);
        if ($qn === '' || $an === '') {
            flash('danger', 'Question and answer are required.');
        } else {
            $d = [$qn, $an, !empty($_POST['is_pending']) ? 1 : 0, !empty($_POST['is_published']) ? 1 : 0, (int) ($_POST['sort_order'] ?? 0)];
            if ($fid) {
                q('UPDATE faqs SET question=?, answer=?, is_pending=?, is_published=?, sort_order=? WHERE id=?', [...$d, $fid]);
                audit('faq_updated', 'faq', $fid);
            } else {
                q('INSERT INTO faqs (question, answer, is_pending, is_published, sort_order) VALUES (?,?,?,?,?)', $d);
                audit('faq_created', 'faq', (int) db()->lastInsertId());
            }
            flash('success', 'FAQ saved.');
        }
    }
    redirect('/admin/faqs');
}
$rows = q_all('SELECT * FROM faqs ORDER BY sort_order, id');
$nextSort = $rows ? max(array_column($rows, 'sort_order')) + 1 : 1;
$admin = ['title' => 'FAQ', 'nav' => 'faqs'];
require APP_ROOT . '/includes/admin_header.php';
$form = function (array $f) {
    $id = (int) ($f['id'] ?? 0);
    ob_start(); ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
      <div class="mb-2"><label class="form-label" for="q<?= $id ?>">Question</label><input class="form-control" id="q<?= $id ?>" name="question" value="<?= e($f['question'] ?? '') ?>" required></div>
      <div class="mb-2"><label class="form-label" for="a<?= $id ?>">Answer</label><textarea class="form-control" id="a<?= $id ?>" name="answer" rows="3" required><?= e($f['answer'] ?? '') ?></textarea></div>
      <div class="d-flex flex-wrap gap-3 align-items-center">
        <div class="form-check"><input class="form-check-input" type="checkbox" id="p<?= $id ?>" name="is_published" value="1"<?= !isset($f['is_published']) || $f['is_published'] ? ' checked' : '' ?>><label class="form-check-label" for="p<?= $id ?>">Published</label></div>
        <div class="form-check"><input class="form-check-input" type="checkbox" id="pd<?= $id ?>" name="is_pending" value="1"<?= !empty($f['is_pending']) ? ' checked' : '' ?>><label class="form-check-label" for="pd<?= $id ?>">Policy pending (shows “Pending” label)</label></div>
        <div class="d-flex align-items-center gap-2"><label class="form-label m-0" for="s<?= $id ?>">Order</label><input class="form-control form-control-sm" style="width:80px" type="number" id="s<?= $id ?>" name="sort_order" value="<?= (int) ($f['sort_order'] ?? 0) ?>"></div>
        <button class="btn btn-sm btn-brand ms-auto"><?= $id ? 'Save' : 'Add question' ?></button>
      </div>
    </form>
    <?php return ob_get_clean();
};
?>
<p class="text-muted">Unconfirmed policies (refunds, cancellations, equipment…) should stay marked <strong>Pending</strong> or unpublished until approved.</p>
<div class="card mb-3"><div class="card-header">Add a question</div><div class="card-body"><?= $form(['sort_order' => $nextSort]) ?></div></div>
<?php foreach ($rows as $f): ?>
  <div class="card mb-2"><div class="card-body">
    <?= $form($f) ?>
    <form method="post" class="mt-1" data-confirm="Delete this question?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $f['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-link text-danger p-0">Delete</button></form>
  </div></div>
<?php endforeach; ?>
<?php require APP_ROOT . '/includes/admin_footer.php';
