<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Laboratories';
$page_heading = 'Laboratories';
$active = 'laboratories';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();

if (($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare('DELETE FROM laboratories WHERE id = ?');
        $stmt->execute([$id]);
        flash_set('success', 'Laboratory deleted.');
    }
    redirect(base_path('/laboratories.php'));
}

$rows = $pdo->query('SELECT id, name, location, image_path, status, created_at FROM laboratories ORDER BY id DESC')->fetchAll();
?>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <div class="pill">Create / Read / Update / Delete</div>
    <div class="actions">
      <a class="btn primary" href="<?= e(base_path('/laboratory_form.php')) ?>">Add Laboratory</a>
    </div>
  </div>

  <table class="table" style="margin-top:14px">
    <thead>
      <tr>
        <th>Name</th>
        <th>Location</th>
        <th>Status</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td>
            <strong>
              <a href="<?= e(base_path('/laboratory.php?id=' . (int)$r['id'])) ?>"><?= e((string)$r['name']) ?></a>
            </strong>
          </td>
          <td><?= e((string)($r['location'] ?? '')) ?></td>
          <td>
            <?php if ($r['status'] === 'in_use'): ?>
              <span class="tag ok">in_use</span>
            <?php else: ?>
              <span class="tag">available</span>
            <?php endif; ?>
          </td>
          <td><?= e((string)$r['created_at']) ?></td>
          <td>
            <div class="actions">
              <a class="btn" href="<?= e(base_path('/laboratory_form.php?id=' . (int)$r['id'])) ?>">Edit</a>
              <a class="btn danger" href="<?= e(base_path('/laboratories.php?action=delete&id=' . (int)$r['id'])) ?>"
                 onclick="return confirmDelete('Delete this laboratory? Computers linked to it will be set to no laboratory.');">
                 Delete
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="5">No laboratories yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

