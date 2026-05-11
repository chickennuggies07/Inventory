<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/util.php';

start_session();
if (current_user()) {
    redirect(base_path('/dashboard.php'));
}

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } elseif (login_user($username, $password)) {
        redirect(base_path('/dashboard.php'));
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login · Lab Inventory</title>
  <link rel="stylesheet" href="<?= e(base_path('/assets/style.css')) ?>" />
  <script src="<?= e(base_path('/assets/app.js')) ?>" defer></script>
</head>
<body>
  <div class="login-screen">
    <section class="login-shell">
      <div class="login-promo">
        <img class="login-mark" src="<?= e(base_path('/uploads/avatars/u1_77be92b32e12abe1.png')) ?>" alt="School logo" />
        <h1>Welcome!</h1>
        <div class="login-line" aria-hidden="true"></div>
        <p>
          Computer Laboratory Inventory System for managing laboratories,
          computer sets, borrowing records, and preventive maintenance.
        </p>
      </div>

      <div class="login-panel">
        <h2>Sign in</h2>
        <?php if ($error): ?>
          <div class="flash error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="on">
          <div class="login-field">
            <label for="username">User name</label>
            <input id="username" name="username" required />
          </div>
          <div class="login-field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required />
          </div>
          <button class="btn primary login-submit" type="submit">Submit</button>
          
        </form>
      </div>
    </section>
  </div>
</body>
</html>

