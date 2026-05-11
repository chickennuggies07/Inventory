<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$pdo = db();
$labId = (int)($_GET['id'] ?? 0);
if ($labId <= 0) {
    flash_set('error', 'Laboratory not found.');
    redirect(base_path('/laboratories.php'));
}

$stmt = $pdo->prepare('SELECT id, name, location, image_path, status FROM laboratories WHERE id = ?');
$stmt->execute([$labId]);
$lab = $stmt->fetch();
if (!$lab) {
    flash_set('error', 'Laboratory not found.');
    redirect(base_path('/laboratories.php'));
}

$title = (string)$lab['name'];
$page_heading = (string)$lab['name'];
$active = 'laboratories';
require __DIR__ . '/partials/layout_top.php';

$computers = $pdo->prepare("
  SELECT id, asset_tag, status, brand, model, serial_no, created_at
  FROM computers
  WHERE laboratory_id = ?
  ORDER BY id DESC
");
$computers->execute([$labId]);
$rows = $computers->fetchAll();

function c_status_tag(string $s): string
{
    $map = [
        'in_use' => 'ok',
        'under_maintenance' => 'warn',
        'critically_damaged' => 'danger',
        'storage' => '',
    ];
    $cls = $map[$s] ?? '';
    return '<span class="tag ' . e($cls) . '">' . e($s) . '</span>';
}
?>

<div class="grid">
  <div class="card span-12">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <div>
        <div class="pill">
          <?= e((string)($lab['location'] ?? '')) ?>
          <?= (string)$lab['location'] !== '' ? ' · ' : '' ?>
          <?= e((string)$lab['status']) ?>
        </div>
        <?php if (!empty($lab['image_path'])): ?>
          <div style="margin-top:10px">
            <img src="<?= e(base_path((string)$lab['image_path'])) ?>" alt="Laboratory image" style="max-width:520px;width:100%;border-radius:14px;border:1px solid var(--border)" />
          </div>
        <?php endif; ?>
      </div>
      <div class="actions">
        <a class="btn" href="<?= e(base_path('/laboratory_form.php?id=' . (int)$lab['id'])) ?>">Edit laboratory</a>
        <a class="btn" href="<?= e(base_path('/laboratories.php')) ?>">Back</a>
      </div>
    </div>
  </div>

  <div class="card span-12">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <div>
        <div class="label">Computers in this laboratory</div>
        <div class="pill" style="margin-top:8px">Total: <strong><?= e((string)count($rows)) ?></strong></div>
      </div>
      <div class="actions">
        <a class="btn primary" href="<?= e(base_path('/computer_form.php?laboratory_id=' . (int)$lab['id'])) ?>">Add Computer</a>
      </div>
    </div>

    <table class="table" style="margin-top:14px">
      <thead>
        <tr>
          <th>Asset Tag</th>
          <th>Status</th>
          <th>Brand/Model</th>
          <th>Serial</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><strong><?= e((string)$r['asset_tag']) ?></strong></td>
            <td><?= c_status_tag((string)$r['status']) ?></td>
            <td><?= e(trim((string)($r['brand'] ?? '') . ' ' . (string)($r['model'] ?? ''))) ?></td>
            <td><?= e((string)($r['serial_no'] ?? '')) ?></td>
            <td>
              <div class="actions">
                <a class="btn" href="<?= e(base_path('/computer_transfer.php?computer_id=' . (int)$r['id'])) ?>">Transfer</a>
                <a class="btn" href="<?= e(base_path('/computer_form.php?id=' . (int)$r['id'])) ?>">Edit</a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
          <tr><td colspan="5">No computers assigned to this laboratory yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

