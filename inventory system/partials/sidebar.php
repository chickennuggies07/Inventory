<?php
declare(strict_types=1);
require_once __DIR__ . '/../lib/util.php';

function nav_link(string $href, string $label, string $key, string $active): string
{
    $cls = $active === $key ? 'active' : '';
    return '<a class="' . e($cls) . '" href="' . e(base_path($href)) . '">' . e($label) . '</a>';
}
?>
<aside class="sidebar" id="app-sidebar">
  <?php $u = current_user(); ?>
  <div class="brand">
    <?php if (!empty($u['avatar_path'])): ?>
      <img class="logo" src="<?= e(base_path((string)$u['avatar_path'])) ?>" alt="Avatar" />
    <?php else: ?>
      <div class="logo" aria-hidden="true"></div>
    <?php endif; ?>
    <div>
      <div class="title">Lab Inventory</div>
      <div class="sub">Computer Laboratory</div>
    </div>
    <button class="btn icon-btn" type="button" data-theme-toggle title="Toggle theme" aria-label="Toggle theme"></button>
  </div>

  <nav class="nav">
    <?= nav_link('/profile.php', 'My Profile', 'profile', $active) ?>
    <?= nav_link('/dashboard.php', 'Dashboard', 'dashboard', $active) ?>
    <?= nav_link('/statistics.php', 'Statistics', 'statistics', $active) ?>
    <?= nav_link('/laboratories.php', 'Laboratories', 'laboratories', $active) ?>
    <?= nav_link('/computers.php', 'Computers', 'computers', $active) ?>
    <?= nav_link('/borrow_history.php', 'Borrow history', 'borrow_history', $active) ?>
    <?= nav_link('/inventory.php', 'Inventory', 'inventory', $active) ?>
    <?= nav_link('/maintenance.php', 'Preventive Maintenance', 'maintenance', $active) ?>
  </nav>

  <div class="side-footer">
    <div class="tag">PHP + MySQL</div>
    <div class="theme-color">
      <label for="themeColorPicker">Theme color</label>
      <div class="theme-color-row">
        <input id="themeColorPicker" type="color" data-theme-color-picker value="#6ea8fe" />
        <button class="btn" type="button" data-theme-color-reset>Reset</button>
      </div>
    </div>
    <div style="margin-top:10px">Tip: Start with Laboratories → Computers → Maintenance.</div>
  </div>
</aside>

