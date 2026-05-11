<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Laboratory';
$page_heading = 'Laboratory';
$active = 'laboratories';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();
$id = (int)($_GET['id'] ?? 0);

$data = [
    'name' => '',
    'location' => '',
    'image_path' => '',
    'status' => 'available',
    'notes' => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM laboratories WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $data['name'] = (string)$row['name'];
        $data['location'] = (string)($row['location'] ?? '');
        $data['image_path'] = (string)($row['image_path'] ?? '');
        $data['status'] = (string)$row['status'];
        $data['notes'] = (string)($row['notes'] ?? '');
    } else {
        flash_set('error', 'Laboratory not found.');
        redirect(base_path('/laboratories.php'));
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['name'] = trim((string)($_POST['name'] ?? ''));
    $data['location'] = trim((string)($_POST['location'] ?? ''));
    $data['status'] = (string)($_POST['status'] ?? 'available');
    $data['notes'] = trim((string)($_POST['notes'] ?? ''));

    $imagePath = $data['image_path'];

    if (isset($_FILES['image']) && is_array($_FILES['image'])) {
        $f = $_FILES['image'];
        if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if (($f['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                flash_set('error', 'Laboratory image upload failed.');
                redirect(base_path('/laboratory_form.php' . ($id > 0 ? '?id=' . $id : '')));
            }

            $tmp = (string)($f['tmp_name'] ?? '');
            $size = (int)($f['size'] ?? 0);
            if ($size <= 0 || $size > 3_000_000) {
                flash_set('error', 'Laboratory image must be under 3MB.');
                redirect(base_path('/laboratory_form.php' . ($id > 0 ? '?id=' . $id : '')));
            }

            $info = @getimagesize($tmp);
            if (!$info || !isset($info['mime'])) {
                flash_set('error', 'Laboratory image must be an image file.');
                redirect(base_path('/laboratory_form.php' . ($id > 0 ? '?id=' . $id : '')));
            }

            $mime = (string)$info['mime'];
            $ext = match ($mime) {
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                default => '',
            };
            if ($ext === '') {
                flash_set('error', 'Only JPG, PNG, or WEBP images are allowed.');
                redirect(base_path('/laboratory_form.php' . ($id > 0 ? '?id=' . $id : '')));
            }

            $dir = __DIR__ . '/uploads/laboratories';
            if (!is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
            if (!is_dir($dir)) {
                flash_set('error', 'Server error: uploads folder not writable.');
                redirect(base_path('/laboratory_form.php' . ($id > 0 ? '?id=' . $id : '')));
            }

            $nameSlug = preg_replace('/[^a-z0-9]+/i', '-', $data['name'] !== '' ? $data['name'] : 'lab');
            $nameSlug = trim((string)$nameSlug, '-');
            if ($nameSlug === '') {
                $nameSlug = 'lab';
            }
            $fileName = $nameSlug . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
            $dst = $dir . '/' . $fileName;

            if (!@move_uploaded_file($tmp, $dst)) {
                flash_set('error', 'Server error: could not save uploaded file.');
                redirect(base_path('/laboratory_form.php' . ($id > 0 ? '?id=' . $id : '')));
            }

            $imagePath = '/uploads/laboratories/' . $fileName;
        }
    }

    if ($data['name'] === '') {
        flash_set('error', 'Name is required.');
    } elseif (!in_array($data['status'], ['in_use','available'], true)) {
        flash_set('error', 'Invalid status.');
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE laboratories SET name = ?, location = ?, image_path = ?, status = ?, notes = ? WHERE id = ?');
            $stmt->execute([
                $data['name'],
                $data['location'] ?: null,
                $imagePath !== '' ? $imagePath : null,
                $data['status'],
                $data['notes'] ?: null,
                $id,
            ]);
            flash_set('success', 'Laboratory updated.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO laboratories (name, location, image_path, status, notes) VALUES (?,?,?,?,?)');
            $stmt->execute([
                $data['name'],
                $data['location'] ?: null,
                $imagePath !== '' ? $imagePath : null,
                $data['status'],
                $data['notes'] ?: null,
            ]);
            flash_set('success', 'Laboratory created.');
        }
        redirect(base_path('/laboratories.php'));
    }
}
?>

<div class="card">
  <form method="post" enctype="multipart/form-data">
    <div class="form-row">
      <div>
        <label for="name">Name *</label>
        <input id="name" name="name" value="<?= e($data['name']) ?>" required />
      </div>
      <div>
        <label for="location">Location</label>
        <input id="location" name="location" value="<?= e($data['location']) ?>" />
      </div>
    </div>

    <div class="form-row" style="margin-top:12px">
      <div>
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="available" <?= $data['status'] === 'available' ? 'selected' : '' ?>>available</option>
          <option value="in_use" <?= $data['status'] === 'in_use' ? 'selected' : '' ?>>in_use</option>
        </select>
      </div>
      <div>
        <label for="notes">Notes</label>
        <input id="notes" name="notes" value="<?= e($data['notes']) ?>" />
      </div>
    </div>

    <div style="margin-top:12px">
      <label for="image">Laboratory image (JPG/PNG/WEBP, max 3MB)</label>
      <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" />
      <?php if ($data['image_path'] !== ''): ?>
        <div style="margin-top:8px">
          <img src="<?= e(base_path($data['image_path'])) ?>" alt="Laboratory image" style="max-width:260px;border-radius:12px;border:1px solid var(--border)" />
        </div>
      <?php endif; ?>
    </div>

    <div class="actions" style="margin-top:14px">
      <button class="btn primary" type="submit"><?= $id > 0 ? 'Save changes' : 'Create laboratory' ?></button>
      <a class="btn" href="<?= e(base_path('/laboratories.php')) ?>">Back</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

