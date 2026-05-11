<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$pdo = db();

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 7;
$listBase = base_path('/computers.php');
$listUrl = static function (int $p) use ($listBase): string {
    return $p <= 1 ? $listBase : $listBase . '?page=' . $p;
};

if (($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare('DELETE FROM computers WHERE id = ?');
        $stmt->execute([$id]);
        flash_set('success', 'Computer deleted.');
    }
    redirect($listUrl($page));
}

if (($_GET['action'] ?? '') === 'return_borrow') {
    $borrowId = (int)($_GET['borrow_id'] ?? 0);
    if ($borrowId > 0) {
        $stmt = $pdo->prepare('UPDATE computer_borrows SET returned_at = NOW() WHERE id = ? AND returned_at IS NULL');
        $stmt->execute([$borrowId]);
        if ($stmt->rowCount() > 0) {
            flash_set('success', 'Return recorded.');
        } else {
            flash_set('error', 'Borrow record not found or already returned.');
        }
    }
    redirect($listUrl($page));
}

$title = 'Computers';
$page_heading = 'Computers';
$active = 'computers';
require __DIR__ . '/partials/layout_top.php';

$total = (int)$pdo->query('SELECT COUNT(*) FROM computers')->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$sql = "
  SELECT c.id, c.asset_tag, c.status, c.brand, c.model, c.serial_no,
         c.mouse, c.keyboard, c.avr, c.system_unit, c.monitor, c.others,
         c.created_at,
         l.name AS lab_name,
         b_open.id AS active_borrow_id,
         b_open.borrower_name AS active_borrower
  FROM computers c
  LEFT JOIN laboratories l ON l.id = c.laboratory_id
  LEFT JOIN computer_borrows b_open
    ON b_open.computer_id = c.id AND b_open.returned_at IS NULL
  ORDER BY c.id DESC
  LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
$rows = $pdo->query($sql)->fetchAll();

function status_tag(string $s): string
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

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <div class="pill">Create / Read / Update / Delete · 7 per page</div>
    <div class="actions">
      <a class="btn" href="<?= e(base_path('/borrow_history.php')) ?>">Borrow history</a>
      <a class="btn primary" href="<?= e(base_path('/computer_form.php')) ?>">Add Computer</a>
    </div>
  </div>

  <table class="table" style="margin-top:14px">
    <thead>
      <tr>
        <th>Asset Tag</th>
        <th>Laboratory</th>
        <th>Status</th>
        <th>Brand/Model</th>
        <th>Serial</th>
        <th>Equipment</th>
        <th>Borrow</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <?php
          $borrowId = $r['active_borrow_id'] !== null ? (int)$r['active_borrow_id'] : 0;
          $isOut = $borrowId > 0;
        ?>
        <tr>
          <td><strong><?= e((string)$r['asset_tag']) ?></strong></td>
          <td><?= e((string)($r['lab_name'] ?? '—')) ?></td>
          <td><?= status_tag((string)$r['status']) ?></td>
          <td><?= e(trim((string)($r['brand'] ?? '') . ' ' . (string)($r['model'] ?? ''))) ?></td>
          <td><?= e((string)($r['serial_no'] ?? '')) ?></td>
          <td>
            <?php
              $eq = [];
              if ((string)($r['mouse'] ?? '') !== '') {
                  $eq[] = 'Mouse';
              }
              if ((string)($r['keyboard'] ?? '') !== '') {
                  $eq[] = 'Keyboard';
              }
              if ((string)($r['avr'] ?? '') !== '') {
                  $eq[] = 'AVR';
              }
              if ((string)($r['system_unit'] ?? '') !== '') {
                  $eq[] = 'System Unit';
              }
              if ((string)($r['monitor'] ?? '') !== '') {
                  $eq[] = 'Monitor';
              }
              if ((string)($r['others'] ?? '') !== '') {
                  $eq[] = 'Others';
              }
              echo e($eq ? implode(', ', $eq) : '—');
            ?>
          </td>
          <td>
            <?php if ($isOut): ?>
              <span class="tag warn" title="Currently borrowed">Out</span>
              <div style="margin-top:6px;font-size:12px;color:var(--muted)"><?= e((string)$r['active_borrower']) ?></div>
            <?php else: ?>
              <span class="tag ok">Available</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="actions">
              <?php if ($isOut): ?>
                <a class="btn primary"
                   href="<?= e(base_path('/computers.php?action=return_borrow&borrow_id=' . $borrowId . ($page > 1 ? '&page=' . $page : ''))) ?>"
                   onclick="return confirmDelete('Mark this computer as returned?');">Return</a>
              <?php else: ?>
                <a class="btn" href="<?= e(base_path('/computer_borrow.php?computer_id=' . (int)$r['id'])) ?>">Borrow</a>
              <?php endif; ?>
              <a class="btn" href="<?= e(base_path('/computer_transfer.php?computer_id=' . (int)$r['id'])) ?>">Transfer</a>
              <a class="btn" href="<?= e(base_path('/computer_form.php?id=' . (int)$r['id'])) ?>">Edit</a>
              <a class="btn danger" href="<?= e(base_path('/computers.php?action=delete&id=' . (int)$r['id'] . ($page > 1 ? '&page=' . $page : ''))) ?>"
                 onclick="return confirmDelete('Delete this computer? Any linked maintenance records will also be deleted.');">
                 Delete
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="8">No computers yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <?php if ($totalPages > 1): ?>
    <div class="actions" style="margin-top:14px">
      <?php if ($page > 1): ?>
        <a class="btn" href="<?= e($listUrl($page - 1)) ?>">Previous</a>
      <?php endif; ?>
      <span class="pill">Page <?= e((string)$page) ?> / <?= e((string)$totalPages) ?> · <?= e((string)$total) ?> total</span>
      <?php if ($page < $totalPages): ?>
        <a class="btn" href="<?= e($listUrl($page + 1)) ?>">Next</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
