<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Inventory';
$page_heading = 'Inventory';
$active = 'inventory';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();

if (($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare('DELETE FROM inventory_items WHERE id = ?');
        $stmt->execute([$id]);
        flash_set('success', 'Inventory item deleted.');
    }
    redirect(base_path('/inventory.php'));
}

$rows = $pdo->query('SELECT id, name, category, quantity, unit, location, created_at FROM inventory_items ORDER BY id DESC')->fetchAll();
?>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <div class="pill">Create / Read / Update / Delete</div>
    <div class="actions">
      <a class="btn primary" href="<?= e(base_path('/inventory_form.php')) ?>">Add Inventory Item</a>
    </div>
  </div>

  <table class="table" style="margin-top:14px">
    <thead>
      <tr>
        <th>Name</th>
        <th>Category</th>
        <th>Qty</th>
        <th>Location</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?= e((string)$r['name']) ?></strong></td>
          <td><?= e((string)($r['category'] ?? '')) ?></td>
          <td><strong><?= e((string)$r['quantity']) ?></strong> <?= e((string)($r['unit'] ?? '')) ?></td>
          <td><?= $r['location'] === 'storage' ? '<span class="tag">storage</span>' : '<span class="tag ok">laboratory</span>' ?></td>
          <td><?= e((string)$r['created_at']) ?></td>
          <td>
            <div class="actions">
              <a class="btn" href="<?= e(base_path('/inventory_form.php?id=' . (int)$r['id'])) ?>">Edit</a>
              <a class="btn danger" href="<?= e(base_path('/inventory.php?action=delete&id=' . (int)$r['id'])) ?>"
                 onclick="return confirmDelete('Delete this inventory item?');">
                 Delete
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="6">No inventory items yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

