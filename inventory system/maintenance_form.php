<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Maintenance';
$page_heading = 'Maintenance';
$active = 'maintenance';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$computers = $pdo->query('SELECT id, asset_tag FROM computers ORDER BY asset_tag ASC')->fetchAll();
$labs = $pdo->query('SELECT id, name FROM laboratories ORDER BY name ASC')->fetchAll();

$data = [
    'computer_id' => '',
    'laboratory_id' => '',
    'scheduled_date' => '',
    'performed_date' => '',
    'status' => 'scheduled',
    'subject' => '',
    'instructor' => '',
    'section' => '',
    'findings' => '',
    'action_taken' => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM preventive_maintenance WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $data['computer_id'] = (string)$row['computer_id'];
        $data['laboratory_id'] = $row['laboratory_id'] === null ? '' : (string)$row['laboratory_id'];
        $data['scheduled_date'] = (string)$row['scheduled_date'];
        $data['performed_date'] = (string)($row['performed_date'] ?? '');
        $data['status'] = (string)$row['status'];
        $data['subject'] = (string)($row['subject'] ?? '');
        $data['instructor'] = (string)($row['instructor'] ?? '');
        $data['section'] = (string)($row['section'] ?? '');
        $data['findings'] = (string)($row['findings'] ?? '');
        $data['action_taken'] = (string)($row['action_taken'] ?? '');
    } else {
        flash_set('error', 'Maintenance record not found.');
        redirect(base_path('/maintenance.php'));
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['computer_id'] = (string)($_POST['computer_id'] ?? '');
    $data['laboratory_id'] = (string)($_POST['laboratory_id'] ?? '');
    $data['scheduled_date'] = (string)($_POST['scheduled_date'] ?? '');
    $data['performed_date'] = (string)($_POST['performed_date'] ?? '');
    $data['status'] = (string)($_POST['status'] ?? 'scheduled');
    $data['subject'] = trim((string)($_POST['subject'] ?? ''));
    $data['instructor'] = trim((string)($_POST['instructor'] ?? ''));
    $data['section'] = trim((string)($_POST['section'] ?? ''));
    $data['findings'] = trim((string)($_POST['findings'] ?? ''));
    $data['action_taken'] = trim((string)($_POST['action_taken'] ?? ''));

    $validStatus = ['scheduled','done','cancelled'];
    $computerId = (int)$data['computer_id'];
    $labId = $data['laboratory_id'] !== '' ? (int)$data['laboratory_id'] : null;
    $performed = $data['performed_date'] !== '' ? $data['performed_date'] : null;

    if ($computerId <= 0) {
        flash_set('error', 'Computer is required.');
    } elseif ($data['scheduled_date'] === '') {
        flash_set('error', 'Scheduled date is required.');
    } elseif (!in_array($data['status'], $validStatus, true)) {
        flash_set('error', 'Invalid status.');
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare("
              UPDATE preventive_maintenance
              SET computer_id=?, laboratory_id=?, scheduled_date=?, performed_date=?, status=?,
                  subject=?, instructor=?, section=?,
                  findings=?, action_taken=?
              WHERE id=?
            ");
            $stmt->execute([
                $computerId,
                $labId,
                $data['scheduled_date'],
                $performed,
                $data['status'],
                $data['subject'] ?: null,
                $data['instructor'] ?: null,
                $data['section'] ?: null,
                $data['findings'] ?: null,
                $data['action_taken'] ?: null,
                $id,
            ]);
            flash_set('success', 'Maintenance record updated.');
        } else {
            $stmt = $pdo->prepare("
              INSERT INTO preventive_maintenance (
                computer_id, laboratory_id, scheduled_date, performed_date, status,
                subject, instructor, section,
                findings, action_taken
              )
              VALUES (?,?,?,?,?, ?,?,?, ?,?)
            ");
            $stmt->execute([
                $computerId,
                $labId,
                $data['scheduled_date'],
                $performed,
                $data['status'],
                $data['subject'] ?: null,
                $data['instructor'] ?: null,
                $data['section'] ?: null,
                $data['findings'] ?: null,
                $data['action_taken'] ?: null,
            ]);
            flash_set('success', 'Maintenance scheduled.');
        }
        redirect(base_path('/maintenance.php'));
    }
}
?>

<div class="card">
  <?php if (!$computers): ?>
    <div class="flash error">
      You need at least one Computer before scheduling maintenance.
      <div style="margin-top:10px">
        <a class="btn primary" href="<?= e(base_path('/computer_form.php')) ?>">Add Computer</a>
      </div>
    </div>
  <?php endif; ?>

  <form method="post">
    <div class="form-row">
      <div>
        <label for="computer_id">Computer *</label>
        <select id="computer_id" name="computer_id" required>
          <option value="">— Select —</option>
          <?php foreach ($computers as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $data['computer_id'] === (string)$c['id'] ? 'selected' : '' ?>>
              <?= e((string)$c['asset_tag']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="laboratory_id">Laboratory (optional)</label>
        <select id="laboratory_id" name="laboratory_id">
          <option value="">— Auto/None —</option>
          <?php foreach ($labs as $l): ?>
            <option value="<?= (int)$l['id'] ?>" <?= $data['laboratory_id'] === (string)$l['id'] ? 'selected' : '' ?>>
              <?= e((string)$l['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row" style="margin-top:12px">
      <div>
        <label for="scheduled_date">Scheduled Date *</label>
        <input id="scheduled_date" name="scheduled_date" type="date" value="<?= e($data['scheduled_date']) ?>" required />
      </div>
      <div>
        <label for="performed_date">Performed Date</label>
        <input id="performed_date" name="performed_date" type="date" value="<?= e($data['performed_date']) ?>" />
      </div>
    </div>

    <div class="form-row" style="margin-top:12px">
      <div>
        <label for="status">Status</label>
        <select id="status" name="status">
          <?php foreach (['scheduled','done','cancelled'] as $s): ?>
            <option value="<?= e($s) ?>" <?= $data['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="findings">Findings</label>
        <input id="findings" name="findings" value="<?= e($data['findings']) ?>" />
      </div>
    </div>

    <div class="card" style="margin-top:14px">
      <div class="pill">Subject Schedule</div>
      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="subject">Subject</label>
          <input id="subject" name="subject" value="<?= e($data['subject']) ?>" placeholder="e.g., Computer Programming 1" />
        </div>
        <div>
          <label for="section">Section</label>
          <input id="section" name="section" value="<?= e($data['section']) ?>" placeholder="e.g., BSIT 2-A" />
        </div>
      </div>
      <div style="margin-top:12px">
        <label for="instructor">Instructor in charge</label>
        <input id="instructor" name="instructor" value="<?= e($data['instructor']) ?>" placeholder="e.g., Juan Dela Cruz" />
      </div>
    </div>

    <div style="margin-top:12px">
      <label for="action_taken">Action Taken</label>
      <textarea id="action_taken" name="action_taken"><?= e($data['action_taken']) ?></textarea>
    </div>

    <div class="actions" style="margin-top:14px">
      <button class="btn primary" type="submit"><?= $id > 0 ? 'Save changes' : 'Schedule maintenance' ?></button>
      <a class="btn" href="<?= e(base_path('/maintenance.php')) ?>">Back</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

