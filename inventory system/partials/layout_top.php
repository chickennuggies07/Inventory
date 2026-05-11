<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/util.php';

start_session();
require_login();

$user = current_user();
$flash = flash_get();
$active = $active ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e($title ?? 'Inventory System') ?></title>
  <link rel="stylesheet" href="<?= e(base_path('/assets/style.css')) ?>" />
  <script src="<?= e(base_path('/assets/app.js')) ?>" defer></script>
</head>
<body>
  <div class="sidebar-backdrop" data-sidebar-backdrop aria-hidden="true"></div>
  <div class="layout">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main class="content">
      <div class="topbar">
        <button class="btn icon-btn nav-toggle" type="button" data-sidebar-toggle aria-label="Open menu" aria-expanded="false" aria-controls="app-sidebar">
          <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
        <h1 class="topbar-title"><?= e($page_heading ?? ($title ?? '')) ?></h1>
        <div class="actions">
          <span class="pill">Logged in as <strong><?= e($user['username'] ?? '') ?></strong></span>
          <a class="btn" href="<?= e(base_path('/logout.php')) ?>">Logout</a>
        </div>
      </div>
      <?php if ($flash): ?>
        <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
      <?php endif; ?>

