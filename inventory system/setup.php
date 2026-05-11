<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';
require_once __DIR__ . '/lib/auth.php';

start_session();

$pdo = db();
$existing = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$message = null;
$type = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $type = 'error';
        $message = 'Username and password are required.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $type = 'error';
            $message = 'That username already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (?,?,?)');
            $stmt->execute([$username, $hash, 'admin']);
            $message = 'Admin user created. You can now log in.';
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Setup · Lab Inventory</title>
  <link rel="stylesheet" href="<?= e(base_path('/assets/style.css')) ?>" />
</head>
<body>
  <div class="login-wrap">
    <div class="card login-card">
      <h1 class="login-title">Initial Setup</h1>
      <p class="login-sub">Create the first admin user (run once).</p>

      <?php if ($message): ?>
        <div class="flash <?= e($type) ?>"><?= e($message) ?></div>
      <?php endif; ?>

      <?php if ($existing > 0): ?>
        <div class="flash error">
          Users already exist in the database. Setup is not required.
          <div style="margin-top:10px">
            <a class="btn primary" href="<?= e(base_path('/index.php')) ?>">Go to login</a>
          </div>
        </div>
      <?php else: ?>
        <form method="post">
          <div style="margin-bottom:12px">
            <label for="username">Admin username</label>
            <input id="username" name="username" required />
          </div>
          <div style="margin-bottom:14px">
            <label for="password">Admin password</label>
            <input id="password" name="password" type="password" required />
          </div>
          <div class="actions">
            <button class="btn primary" type="submit">Create admin</button>
            <a class="btn" href="<?= e(base_path('/index.php')) ?>">Back</a>
          </div>
        </form>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

