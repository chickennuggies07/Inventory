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

$stmt = $pdo->prepare('SELECT id, asset_tag FROM computers WHERE id = ?');
$stmt->execute([$computerId]);
$computer = $stmt->fetch();
if (!$computer) {
    flash_set('error', 'Computer not found.');
    redirect(base_path('/computers.php'));
}

$title = 'Borrow computer';
$page_heading = 'Borrow · ' . (string)$computer['asset_tag'];
$active = 'computers';

$data = [
    'borrower_name' => '',
    'borrowed_at' => '',
    'purpose' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['borrower_name'] = trim((string)($_POST['borrower_name'] ?? ''));
    $data['purpose'] = trim((string)($_POST['purpose'] ?? ''));
    $rawDt = trim((string)($_POST['borrowed_at'] ?? ''));

    if ($data['borrower_name'] === '') {
        flash_set('error', 'Borrower name is required.');
    } else {
        $borrowedAt = null;
        if ($rawDt === '') {
            $borrowedAt = (new DateTimeImmutable('now'))->format('Y-m-d H:i:s');
        } else {
            $dt = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $rawDt)
                ?: DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $rawDt);
            if ($dt === false) {
                flash_set('error', 'Invalid date and time.');
            } else {
                $borrowedAt = $dt->format('Y-m-d H:i:s');
            }
        }
        if ($borrowedAt !== null) {
            $check = $pdo->prepare('SELECT id FROM computer_borrows WHERE computer_id = ? AND returned_at IS NULL LIMIT 1');
            $check->execute([$computerId]);
            if ($check->fetch()) {
                flash_set('error', 'This computer already has an open borrow.');
            } else {
                $ins = $pdo->prepare(
                    'INSERT INTO computer_borrows (computer_id, borrower_name, borrowed_at, purpose) VALUES (?,?,?,?)'
                );
                $ins->execute([
                    $computerId,
                    $data['borrower_name'],
                    $borrowedAt,
                    $data['purpose'] !== '' ? $data['purpose'] : null,
                ]);
                flash_set('success', 'Borrow recorded for ' . $data['borrower_name'] . '.');
                redirect(base_path('/computers.php'));
            }
        }
    }
    $data['borrowed_at'] = $rawDt !== '' ? $rawDt : (new DateTimeImmutable('now'))->format('Y-m-d\TH:i');
} else {
    $openStmt = $pdo->prepare('SELECT id FROM computer_borrows WHERE computer_id = ? AND returned_at IS NULL LIMIT 1');
    $openStmt->execute([$computerId]);
    if ($openStmt->fetch()) {
        flash_set('error', 'This computer already has an open borrow. Return it before borrowing again.');
        redirect(base_path('/computers.php'));
    }
    $data['borrowed_at'] = (new DateTimeImmutable('now'))->format('Y-m-d\TH:i');
}

require __DIR__ . '/partials/layout_top.php';
?>

<div class="card">
  <div class="pill">Asset tag: <strong><?= e((string)$computer['asset_tag']) ?></strong></div>

  <form method="post" style="margin-top:14px">
    <div class="form-row">
      <div>
        <label for="borrower_name">Borrower name *</label>
        <input id="borrower_name" name="borrower_name" value="<?= e($data['borrower_name']) ?>" required />
      </div>
      <div>
        <label for="borrowed_at">Date &amp; time *</label>
        <input id="borrowed_at" name="borrowed_at" type="datetime-local" value="<?= e($data['borrowed_at']) ?>" required />
      </div>
    </div>
    <div style="margin-top:12px">
      <label for="purpose">Purpose</label>
      <textarea id="purpose" name="purpose" placeholder="Reason for borrowing (optional)"><?= e($data['purpose']) ?></textarea>
    </div>
    <div class="actions" style="margin-top:14px">
      <button class="btn primary" type="submit">Record borrow</button>
      <a class="btn" href="<?= e(base_path('/computers.php')) ?>">Cancel</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>
