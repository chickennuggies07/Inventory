<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$pdo = db();
$computerId = (int)($_GET['computer_id'] ?? 0);

if ($computerId <= 0) {
    flash_set('error', 'Invalid computer.');
    redirect(base_path('/computers.php'));
}

$stmt = $pdo->prepare('SELECT id, asset_tag, laboratory_id FROM computers WHERE id = ?');
$stmt->execute([$computerId]);
$computer = $stmt->fetch();
if (!$computer) {
    flash_set('error', 'Computer not found.');
    redirect(base_path('/computers.php'));
}

$currentLabId = $computer['laboratory_id'] !== null ? (int)$computer['laboratory_id'] : null;

$labs = $pdo->query('SELECT id, name FROM laboratories ORDER BY name ASC')->fetchAll();

$targetLabId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetLabId = (string)($_POST['laboratory_id'] ?? '');
    $targetId = $targetLabId !== '' ? (int)$targetLabId : null;

    if ($targetId === null) {
        flash_set('error', 'Please select a target laboratory.');
    } elseif ($targetId === $currentLabId) {
        flash_set('error', 'Computer is already in that laboratory.');
    } else {
        $up = $pdo->prepare('UPDATE computers SET laboratory_id = ? WHERE id = ?');
        $up->execute([$targetId, $computerId]);
        flash_set('success', 'Computer transferred successfully.');
        redirect(base_path('/computers.php'));
    }
    $targetLabId = (string)($_POST['laboratory_id'] ?? '');
}

$title = 'Transfer computer';
$page_heading = 'Transfer · ' . (string)$computer['asset_tag'];
$active = 'computers';
require __DIR__ . '/partials/layout_top.php';
?>

<div class="card">
  <div class="pill">Asset tag: <strong><?= e((string)$computer['asset_tag']) ?></strong></div>
  <div class="pill" style="margin-top:8px">
    Current lab: <strong>
      <?php
        $currentName = '— None —';
        foreach ($labs as $l) {
            if ((int)$l['id'] === $currentLabId) {
                $currentName = (string)$l['name'];
                break;
            }
        }
        echo e($currentName);
      ?>
    </strong>
  </div>

  <form method="post" style="margin-top:14px">
    <div class="form-row">
      <div>
        <label for="laboratory_id">Transfer to laboratory *</label>
        <select id="laboratory_id" name="laboratory_id" required>
          <option value="">— Select laboratory —</option>
          <?php foreach ($labs as $l): ?>
            <?php if ((int)$l['id'] !== $currentLabId): ?>
              <option value="<?= (int)$l['id'] ?>" <?= $targetLabId === (string)$l['id'] ? 'selected' : '' ?>>
                <?= e((string)$l['name']) ?>
              </option>
            <?php endif; ?>
          <?php endforeach; ?>
          <?php if (count($labs) <= 1 || (count($labs) === 1 && $currentLabId !== null)): ?>
            <option value="">— No other labs —</option>
          <?php endif; ?>
        </select>
      </div>
      <div></div>
    </div>
    <div class="actions" style="margin-top:14px">
      <button class="btn primary" type="submit">Transfer</button>
      <a class="btn" href="<?= e(base_path('/computers.php')) ?>">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
