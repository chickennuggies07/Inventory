<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Profile';
$page_heading = 'My Profile';
$active = 'profile';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();
$me = current_user();
if (!$me) {
    redirect(base_path('/index.php'));
}

$id = (int)$me['id'];

$stmt = $pdo->prepare('SELECT id, username, full_name, email, avatar_path FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$row = $stmt->fetch() ?: [];

$data = [
    'username' => (string)($row['username'] ?? ($me['username'] ?? '')),
    'full_name' => (string)($row['full_name'] ?? ''),
    'email' => (string)($row['email'] ?? ''),
    'avatar_path' => (string)($row['avatar_path'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['full_name'] = trim((string)($_POST['full_name'] ?? ''));
    $data['email'] = trim((string)($_POST['email'] ?? ''));
    $newUsername = trim((string)($_POST['username'] ?? ''));

    if ($newUsername === '') {
        flash_set('error', 'Username is required.');
    } else {
        // Optional avatar upload
        $avatarPath = $data['avatar_path'];
        if (isset($_FILES['avatar']) && is_array($_FILES['avatar'])) {
            $f = $_FILES['avatar'];
            if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                if (($f['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                    flash_set('error', 'Avatar upload failed.');
                    redirect(base_path('/profile.php'));
                }

                $tmp = (string)($f['tmp_name'] ?? '');
                $size = (int)($f['size'] ?? 0);
                if ($size <= 0 || $size > 2_000_000) {
                    flash_set('error', 'Avatar must be under 2MB.');
                    redirect(base_path('/profile.php'));
                }

                $info = @getimagesize($tmp);
                if (!$info || !isset($info['mime'])) {
                    flash_set('error', 'Avatar must be an image.');
                    redirect(base_path('/profile.php'));
                }

                $mime = (string)$info['mime'];
                $ext = match ($mime) {
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    default => '',
                };
                if ($ext === '') {
                    flash_set('error', 'Only JPG, PNG, or WEBP avatars are allowed.');
                    redirect(base_path('/profile.php'));
                }

                $dir = __DIR__ . '/uploads/avatars';
                if (!is_dir($dir)) {
                    @mkdir($dir, 0777, true);
                }
                if (!is_dir($dir)) {
                    flash_set('error', 'Server error: uploads folder not writable.');
                    redirect(base_path('/profile.php'));
                }

                $name = 'u' . $id . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                $dst = $dir . '/' . $name;
                if (!@move_uploaded_file($tmp, $dst)) {
                    flash_set('error', 'Server error: could not save uploaded file.');
                    redirect(base_path('/profile.php'));
                }

                $avatarPath = '/uploads/avatars/' . $name;
            }
        }

        // Ensure username unique (exclude self)
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1');
        $stmt->execute([$newUsername, $id]);
        if ($stmt->fetch()) {
            flash_set('error', 'That username is already taken.');
        } else {
            $stmt = $pdo->prepare('UPDATE users SET username=?, full_name=?, email=?, avatar_path=? WHERE id=?');
            $stmt->execute([
                $newUsername,
                $data['full_name'] !== '' ? $data['full_name'] : null,
                $data['email'] !== '' ? $data['email'] : null,
                $avatarPath !== '' ? $avatarPath : null,
                $id,
            ]);
            refresh_session_user($id);
            flash_set('success', 'Profile updated.');
            redirect(base_path('/profile.php'));
        }
    }

    $data['username'] = $newUsername;
    $data['avatar_path'] = $avatarPath ?? $data['avatar_path'];
}
?>

<div class="grid">
  <div class="card span-12">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <div>
        <div class="label">Account</div>
        <div class="pill" style="margin-top:8px">Update your info and profile picture</div>
      </div>
    </div>

    <form method="post" enctype="multipart/form-data" style="margin-top:14px">
      <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap">
        <div style="width:74px;height:74px;border-radius:16px;border:1px solid var(--border);overflow:hidden;background:rgba(255,255,255,.03);display:grid;place-items:center">
          <?php if ($data['avatar_path'] !== ''): ?>
            <img src="<?= e(base_path($data['avatar_path'])) ?>" alt="Avatar" style="width:100%;height:100%;object-fit:cover" />
          <?php else: ?>
            <div class="pill">No photo</div>
          <?php endif; ?>
        </div>
        <div style="min-width:260px;flex:1">
          <label for="avatar">Profile picture (JPG/PNG/WEBP, max 2MB)</label>
          <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" />
        </div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="username">Username *</label>
          <input id="username" name="username" value="<?= e($data['username']) ?>" required />
        </div>
        <div>
          <label for="full_name">Full name</label>
          <input id="full_name" name="full_name" value="<?= e($data['full_name']) ?>" />
        </div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="<?= e($data['email']) ?>" />
        </div>
        <div>
          <label>Role</label>
          <input value="<?= e((string)($me['role'] ?? '')) ?>" disabled />
        </div>
      </div>

      <div class="actions" style="margin-top:14px">
        <button class="btn primary" type="submit">Save profile</button>
        <a class="btn" href="<?= e(base_path('/dashboard.php')) ?>">Back</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

