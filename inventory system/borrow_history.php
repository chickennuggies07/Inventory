<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Borrow history';
$page_heading = 'Borrow & return history';
$active = 'borrow_history';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();
$perPage = 20;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$total = (int)$pdo->query('SELECT COUNT(*) FROM computer_borrows')->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
if ($page > $pages) {
    $page = $pages;
    $offset = ($page - 1) * $perPage;
}

$sql = "
  SELECT b.id, b.borrower_name, b.borrowed_at, b.purpose, b.returned_at,
         c.asset_tag, c.id AS computer_id
  FROM computer_borrows b
  JOIN computers c ON c.id = b.computer_id
  ORDER BY b.borrowed_at DESC
  LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
$rows = $pdo->query($sql)->fetchAll();
?>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <div class="pill">All borrow / return records</div>
    <a class="btn" href="<?= e(base_path('/computers.php')) ?>">Back to computers</a>
  </div>

  <table class="table" style="margin-top:14px">
    <thead>
      <tr>
        <th>Asset tag</th>
        <th>Borrower</th>
        <th>Borrowed at</th>
        <th>Purpose</th>
        <th>Status</th>
        <th>Returned at</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <?php
          $returned = $r['returned_at'] !== null && (string)$r['returned_at'] !== '';
        ?>
        <tr>
          <td>
            <a href="<?= e(base_path('/computer_form.php?id=' . (int)$r['computer_id'])) ?>">
              <strong><?= e((string)$r['asset_tag']) ?></strong>
            </a>
          </td>
          <td><?= e((string)$r['borrower_name']) ?></td>
          <td><?= e((string)$r['borrowed_at']) ?></td>
          <td><?= e((string)($r['purpose'] ?? '') ?: '—') ?></td>
          <td>
            <?php if ($returned): ?>
              <span class="tag ok">Returned</span>
            <?php else: ?>
              <span class="tag warn">Out</span>
            <?php endif; ?>
          </td>
          <td><?= $returned ? e((string)$r['returned_at']) : '—' ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="6">No borrow records yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <?php if ($pages > 1): ?>
    <div class="actions" style="margin-top:14px">
      <?php if ($page > 1): ?>
        <a class="btn" href="<?= e(base_path('/borrow_history.php?page=' . ($page - 1))) ?>">Previous</a>
      <?php endif; ?>
      <span class="pill">Page <?= e((string)$page) ?> / <?= e((string)$pages) ?></span>
      <?php if ($page < $pages): ?>
        <a class="btn" href="<?= e(base_path('/borrow_history.php?page=' . ($page + 1))) ?>">Next</a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
