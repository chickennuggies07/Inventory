<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Inventory Item';
$page_heading = 'Inventory Item';
$active = 'inventory';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$data = [
    'name' => '',
    'category' => '',
    'quantity' => '0',
    'unit' => '',
    'location' => 'storage',
    'notes' => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM inventory_items WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $data['name'] = (string)$row['name'];
        $data['category'] = (string)($row['category'] ?? '');
        $data['quantity'] = (string)$row['quantity'];
        $data['unit'] = (string)($row['unit'] ?? '');
        $data['location'] = (string)$row['location'];
        $data['notes'] = (string)($row['notes'] ?? '');
    } else {
        flash_set('error', 'Inventory item not found.');
        redirect(base_path('/inventory.php'));
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name'] = trim((string)($_POST['name'] ?? ''));
    $data['category'] = trim((string)($_POST['category'] ?? ''));
    $data['quantity'] = (string)($_POST['quantity'] ?? '0');
    $data['unit'] = trim((string)($_POST['unit'] ?? ''));
    $data['location'] = (string)($_POST['location'] ?? 'storage');
    $data['notes'] = trim((string)($_POST['notes'] ?? ''));

    $qty = (int)$data['quantity'];
    if ($qty < 0) {
        $qty = 0;
    }

    if ($data['name'] === '') {
        flash_set('error', 'Name is required.');
    } elseif (!in_array($data['location'], ['storage','laboratory'], true)) {
        flash_set('error', 'Invalid location.');
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE inventory_items SET name=?, category=?, quantity=?, unit=?, location=?, notes=? WHERE id=?');
            $stmt->execute([
                $data['name'],
                $data['category'] ?: null,
                $qty,
                $data['unit'] ?: null,
                $data['location'],
                $data['notes'] ?: null,
                $id,
            ]);
            flash_set('success', 'Inventory item updated.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO inventory_items (name, category, quantity, unit, location, notes) VALUES (?,?,?,?,?,?)');
            $stmt->execute([
                $data['name'],
                $data['category'] ?: null,
                $qty,
                $data['unit'] ?: null,
                $data['location'],
                $data['notes'] ?: null,
            ]);
            flash_set('success', 'Inventory item created.');
        }
        redirect(base_path('/inventory.php'));
    }
}
?>

<div class="card">
  <form method="post">
    <div class="form-row">
      <div>
        <label for="name">Name *</label>
        <input id="name" name="name" value="<?= e($data['name']) ?>" required />
      </div>
      <div>
        <label for="category">Category</label>
        <input id="category" name="category" value="<?= e($data['category']) ?>" />
      </div>
    </div>

    <div class="form-row" style="margin-top:12px">
      <div>
        <label for="quantity">Quantity</label>
        <input id="quantity" name="quantity" type="number" min="0" value="<?= e($data['quantity']) ?>" />
      </div>
      <div>
        <label for="unit">Unit</label>
        <input id="unit" name="unit" value="<?= e($data['unit']) ?>" placeholder="pcs, box, set..." />
      </div>
    </div>

    <div class="form-row" style="margin-top:12px">
      <div>
        <label for="location">Location</label>
        <select id="location" name="location">
          <option value="storage" <?= $data['location'] === 'storage' ? 'selected' : '' ?>>storage</option>
          <option value="laboratory" <?= $data['location'] === 'laboratory' ? 'selected' : '' ?>>laboratory</option>
        </select>
      </div>
      <div>
        <label for="notes">Notes</label>
        <input id="notes" name="notes" value="<?= e($data['notes']) ?>" />
      </div>
    </div>

    <div class="actions" style="margin-top:14px">
      <button class="btn primary" type="submit"><?= $id > 0 ? 'Save changes' : 'Create item' ?></button>
      <a class="btn" href="<?= e(base_path('/inventory.php')) ?>">Back</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

