<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
$title = 'Statistics';
$page_heading = 'Statistics';
$active = 'statistics';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();

$computerStatusRows = $pdo->query("
  SELECT status, COUNT(*) AS total
  FROM computers
  GROUP BY status
  ORDER BY total DESC
")->fetchAll();

$labStatusRows = $pdo->query("
  SELECT status, COUNT(*) AS total
  FROM laboratories
  GROUP BY status
  ORDER BY total DESC
")->fetchAll();

$inventoryByLocation = $pdo->query("
  SELECT location, COALESCE(SUM(quantity),0) AS total
  FROM inventory_items
  GROUP BY location
")->fetchAll();

$computersTotal = (int)$pdo->query("SELECT COUNT(*) FROM computers")->fetchColumn();
$computersInUse = (int)$pdo->query("SELECT COUNT(*) FROM computers WHERE status='in_use'")->fetchColumn();
$labsTotal = (int)$pdo->query("SELECT COUNT(*) FROM laboratories")->fetchColumn();
$labsInUse = (int)$pdo->query("SELECT COUNT(*) FROM laboratories WHERE status='in_use'")->fetchColumn();

// "Often used" approximation (no history table): labs with the most computers currently in use.
$mostUsedLab = $pdo->query("
  SELECT l.id, l.name, COUNT(*) AS total_in_use
  FROM computers c
  JOIN laboratories l ON l.id = c.laboratory_id
  WHERE c.status='in_use'
  GROUP BY l.id, l.name
  ORDER BY total_in_use DESC, l.name ASC
  LIMIT 1
")->fetch();

// "Often not used" approximation: labs currently marked available.
$mostNotUsedLab = $pdo->query("
  SELECT id, name
  FROM laboratories
  WHERE status='available'
  ORDER BY name ASC
  LIMIT 1
")->fetch();

$computerUsePct = $computersTotal > 0 ? (int)round(($computersInUse / $computersTotal) * 100) : 0;
$labUsePct = $labsTotal > 0 ? (int)round(($labsInUse / $labsTotal) * 100) : 0;

// Laboratory performance: each lab with total computers, in use, utilization %
$labPerformance = $pdo->query("
  SELECT l.id, l.name, l.status,
         COUNT(c.id) AS total_computers,
         SUM(CASE WHEN c.status = 'in_use' THEN 1 ELSE 0 END) AS in_use_count
  FROM laboratories l
  LEFT JOIN computers c ON c.laboratory_id = l.id
  GROUP BY l.id, l.name, l.status
  ORDER BY total_computers DESC, l.name ASC
")->fetchAll();
?>

<div class="grid">
  <div class="card span-12">
    <div class="label">Usage overview</div>
    <div class="pill" style="margin-top:8px">Circular view of in-use vs total</div>
    <div class="grid" style="margin-top:12px">
      <div class="span-6">
        <div style="display:flex;gap:18px;align-items:center">
          <div class="donut" style="--p:<?= (int)$computerUsePct ?>;--c:var(--accent)"><span><?= (int)$computerUsePct ?>%</span></div>
          <div>
            <div class="label" style="font-size:13px">Computers in use</div>
            <div style="margin-top:6px;font-size:18px"><strong><?= e((string)$computersInUse) ?></strong> / <?= e((string)$computersTotal) ?></div>
            <div class="pill" style="margin-top:8px">
              Most used lab: <strong><?= e((string)($mostUsedLab['name'] ?? '—')) ?></strong>
              <?php if (($mostUsedLab['total_in_use'] ?? null) !== null): ?>
                (<?= e((string)$mostUsedLab['total_in_use']) ?> in use)
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="span-6">
        <div style="display:flex;gap:18px;align-items:center">
          <div class="donut" style="--p:<?= (int)$labUsePct ?>;--c:var(--ok)"><span><?= (int)$labUsePct ?>%</span></div>
          <div>
            <div class="label" style="font-size:13px">Laboratories in use</div>
            <div style="margin-top:6px;font-size:18px"><strong><?= e((string)$labsInUse) ?></strong> / <?= e((string)$labsTotal) ?></div>
            <div class="pill" style="margin-top:8px">
              Often not used (available): <strong><?= e((string)($mostNotUsedLab['name'] ?? '—')) ?></strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card span-6">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px">
      <div>
        <div class="label">Computers by status</div>
        <div class="pill" style="margin-top:8px">Based on `computers.status`</div>
      </div>
    </div>
    <table class="table" style="margin-top:12px">
      <thead>
        <tr>
          <th>Status</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($computerStatusRows as $r): ?>
          <tr>
            <td><?= e((string)$r['status']) ?></td>
            <td><strong><?= e((string)$r['total']) ?></strong></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$computerStatusRows): ?>
          <tr><td colspan="2">No computer records yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card span-6">
    <div class="label">Laboratories by status</div>
    <div class="pill" style="margin-top:8px">Based on `laboratories.status`</div>
    <table class="table" style="margin-top:12px">
      <thead>
        <tr>
          <th>Status</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($labStatusRows as $r): ?>
          <tr>
            <td><?= e((string)$r['status']) ?></td>
            <td><strong><?= e((string)$r['total']) ?></strong></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$labStatusRows): ?>
          <tr><td colspan="2">No laboratory records yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card span-12">
    <div class="label">Laboratory performance</div>
    <div class="pill" style="margin-top:8px">Computer utilization per laboratory</div>
    <table class="table" style="margin-top:12px">
      <thead>
        <tr>
          <th>Laboratory</th>
          <th>Lab status</th>
          <th>Total computers</th>
          <th>In use</th>
          <th>Utilization</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($labPerformance as $r): ?>
          <?php
            $total = (int)$r['total_computers'];
            $inUse = (int)$r['in_use_count'];
            $pct = $total > 0 ? (int)round(($inUse / $total) * 100) : 0;
          ?>
          <tr>
            <td><strong><?= e((string)$r['name']) ?></strong></td>
            <td><span class="tag<?= $r['status'] === 'in_use' ? ' ok' : '' ?>"><?= e((string)$r['status']) ?></span></td>
            <td><?= e((string)$total) ?></td>
            <td><?= e((string)$inUse) ?></td>
            <td><strong><?= e((string)$pct) ?>%</strong></td>
            <td>
              <a class="btn" href="<?= e(base_path('/laboratory.php?id=' . (int)$r['id'])) ?>">View</a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$labPerformance): ?>
          <tr><td colspan="6">No laboratories yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card span-12">
    <div class="label">Inventory totals by location</div>
    <div class="pill" style="margin-top:8px">Storage vs Laboratory</div>
    <table class="table" style="margin-top:12px">
      <thead>
        <tr>
          <th>Location</th>
          <th>Total Quantity</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($inventoryByLocation as $r): ?>
          <tr>
            <td><?= e((string)$r['location']) ?></td>
            <td><strong><?= e((string)$r['total']) ?></strong></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$inventoryByLocation): ?>
          <tr><td colspan="2">No inventory records yet.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

