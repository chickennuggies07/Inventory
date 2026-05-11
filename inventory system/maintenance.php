<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Preventive Maintenance';
$page_heading = 'Preventive Maintenance';
$active = 'maintenance';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();

if (($_GET['action'] ?? '') === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare('DELETE FROM preventive_maintenance WHERE id = ?');
        $stmt->execute([$id]);
        flash_set('success', 'Maintenance record deleted.');
    }
    redirect(base_path('/maintenance.php'));
}

$rows = $pdo->query("
  SELECT pm.id, pm.scheduled_date, pm.performed_date, pm.status,
         pm.subject, pm.instructor, pm.section,
         c.asset_tag,
         l.name AS lab_name
  FROM preventive_maintenance pm
  JOIN computers c ON c.id = pm.computer_id
  LEFT JOIN laboratories l ON l.id = pm.laboratory_id
  ORDER BY pm.scheduled_date DESC, pm.id DESC
")->fetchAll();

function pm_tag(string $s): string
{
    $map = [
        'scheduled' => 'warn',
        'done' => 'ok',
        'cancelled' => 'danger',
    ];
    $cls = $map[$s] ?? '';
    return '<span class="tag ' . e($cls) . '">' . e($s) . '</span>';
}
?>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <div class="pill">Create / Read / Update / Delete</div>
    <div class="actions">
      <a class="btn primary" href="<?= e(base_path('/maintenance_form.php')) ?>">Schedule Maintenance</a>
    </div>
  </div>

  <table class="table" style="margin-top:14px">
    <thead>
      <tr>
        <th>Computer</th>
        <th>Laboratory</th>
        <th>Subject / Section</th>
        <th>Instructor</th>
        <th>Scheduled</th>
        <th>Performed</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?= e((string)$r['asset_tag']) ?></strong></td>
          <td><?= e((string)($r['lab_name'] ?? '—')) ?></td>
          <td><?= e(trim((string)($r['subject'] ?? '') . ((string)($r['section'] ?? '') !== '' ? ' · ' . (string)$r['section'] : ''))) ?: '—' ?></td>
          <td><?= e((string)($r['instructor'] ?? '')) ?: '—' ?></td>
          <td><?= e((string)$r['scheduled_date']) ?></td>
          <td><?= e((string)($r['performed_date'] ?? '—')) ?></td>
          <td><?= pm_tag((string)$r['status']) ?></td>
          <td>
            <div class="actions">
              <a class="btn" href="<?= e(base_path('/maintenance_form.php?id=' . (int)$r['id'])) ?>">Edit</a>
              <a class="btn danger" href="<?= e(base_path('/maintenance.php?action=delete&id=' . (int)$r['id'])) ?>"
                 onclick="return confirmDelete('Delete this maintenance record?');">
                 Delete
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="8">No maintenance records yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

