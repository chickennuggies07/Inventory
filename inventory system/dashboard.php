<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
$title = 'Dashboard';
$page_heading = 'Dashboard';
$active = 'dashboard';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();

$computersTotal = (int)$pdo->query("SELECT COUNT(*) FROM computers")->fetchColumn();
$computersInUse = (int)$pdo->query("SELECT COUNT(*) FROM computers WHERE status = 'in_use'")->fetchColumn();
$computersMaintenance = (int)$pdo->query("SELECT COUNT(*) FROM computers WHERE status = 'under_maintenance'")->fetchColumn();
$computersStorage = (int)$pdo->query("SELECT COUNT(*) FROM computers WHERE status = 'storage'")->fetchColumn();
$labsInUse = (int)$pdo->query("SELECT COUNT(*) FROM laboratories WHERE status = 'in_use'")->fetchColumn();
$labsTotal = (int)$pdo->query("SELECT COUNT(*) FROM laboratories")->fetchColumn();
$inventoryStorage = (int)$pdo->query("SELECT COALESCE(SUM(quantity),0) FROM inventory_items WHERE location = 'storage'")->fetchColumn();
$computersCritical = (int)$pdo->query("SELECT COUNT(*) FROM computers WHERE status = 'critically_damaged'")->fetchColumn();
$openBorrows = (int)$pdo->query("SELECT COUNT(*) FROM computer_borrows WHERE returned_at IS NULL")->fetchColumn();

$labSlides = $pdo->query("
  SELECT id, name, location, image_path, status
  FROM laboratories
  ORDER BY status = 'in_use' DESC, id DESC
  LIMIT 10
")->fetchAll();

$statusBreakdown = $pdo->query("
  SELECT status, COUNT(*) AS total
  FROM computers
  GROUP BY status
  ORDER BY total DESC
")->fetchAll();

$labPerformance = $pdo->query("
  SELECT l.id, l.name,
         COUNT(c.id) AS total_computers,
         SUM(CASE WHEN c.status='in_use' THEN 1 ELSE 0 END) AS in_use_count
  FROM laboratories l
  LEFT JOIN computers c ON c.laboratory_id = l.id
  GROUP BY l.id, l.name
  ORDER BY in_use_count DESC, total_computers DESC, l.name ASC
  LIMIT 6
")->fetchAll();

$computerUsePct = $computersTotal > 0 ? (int)round(($computersInUse / $computersTotal) * 100) : 0;
$labUsePct = $labsTotal > 0 ? (int)round(($labsInUse / $labsTotal) * 100) : 0;
?>

<div class="grid">
  <div class="card span-12">
    <div class="analytics-header">
      <div>
        <h2>Operations analytics</h2>
        <p class="analytics-caption">Live overview of computer sets, laboratories, and borrowing activity.</p>
      </div>
      <span class="pill">Auto-updated from your records</span>
    </div>
  </div>

  <div class="card span-3">
    <div class="kpi large">
      <div>
        <div class="label">Computer sets in use</div>
        <div class="num"><?= e((string)$computersInUse) ?></div>
        <div class="delta"><?= e((string)$computerUsePct) ?>% of <?= e((string)$computersTotal) ?> total</div>
        <span class="tag ok">Active</span>
      </div>
    </div>
  </div>

  <div class="card span-3">
    <div class="kpi large">
      <div>
        <div class="label">Under maintenance</div>
        <div class="num"><?= e((string)$computersMaintenance) ?></div>
        <div class="delta">Needs scheduling and follow-up</div>
        <span class="tag warn">Maintenance</span>
      </div>
    </div>
  </div>

  <div class="card span-3">
    <div class="kpi large">
      <div>
        <div class="label">Open borrows</div>
        <div class="num"><?= e((string)$openBorrows) ?></div>
        <div class="delta">Computers currently out</div>
        <span class="tag warn">Borrowed</span>
      </div>
    </div>
  </div>

  <div class="card span-3">
    <div class="kpi large">
      <div>
        <div class="label">Laboratories in use</div>
        <div class="num"><?= e((string)$labsInUse) ?></div>
        <div class="delta"><?= e((string)$labUsePct) ?>% of <?= e((string)$labsTotal) ?> total labs</div>
        <span class="tag ok">In Use</span>
      </div>
    </div>
  </div>

  <div class="card span-6">
    <div class="label">Computer status distribution</div>
    <div class="analytics-list">
      <?php foreach ($statusBreakdown as $s): ?>
        <?php
          $t = (int)$s['total'];
          $pct = $computersTotal > 0 ? (int)round(($t / $computersTotal) * 100) : 0;
        ?>
        <div class="item">
          <div style="flex:1;min-width:0">
            <div style="display:flex;justify-content:space-between;gap:10px">
              <strong><?= e((string)$s['status']) ?></strong>
              <span><?= e((string)$t) ?></span>
            </div>
            <div class="bar" style="margin-top:8px"><span style="width:<?= (int)$pct ?>%"></span></div>
          </div>
          <span class="pill"><?= e((string)$pct) ?>%</span>
        </div>
      <?php endforeach; ?>
      <?php if (!$statusBreakdown): ?>
        <div class="item">No computer records yet.</div>
      <?php endif; ?>
    </div>
  </div>

  <div class="card span-6">
    <div class="label">Top laboratory utilization</div>
    <div class="analytics-list">
      <?php foreach ($labPerformance as $l): ?>
        <?php
          $total = (int)$l['total_computers'];
          $inUse = (int)$l['in_use_count'];
          $pct = $total > 0 ? (int)round(($inUse / $total) * 100) : 0;
        ?>
        <div class="item">
          <div style="flex:1;min-width:0">
            <div style="display:flex;justify-content:space-between;gap:10px">
              <strong><?= e((string)$l['name']) ?></strong>
              <span><?= e((string)$inUse) ?> / <?= e((string)$total) ?></span>
            </div>
            <div class="bar" style="margin-top:8px"><span style="width:<?= (int)$pct ?>%"></span></div>
          </div>
          <span class="pill"><?= e((string)$pct) ?>%</span>
        </div>
      <?php endforeach; ?>
      <?php if (!$labPerformance): ?>
        <div class="item">No laboratory records yet.</div>
      <?php endif; ?>
    </div>
  </div>

  <div class="card span-4">
    <div class="kpi">
      <div>
        <div class="label">Inventory in storage/stock</div>
        <div class="num"><?= e((string)$inventoryStorage) ?></div>
        <span class="tag">Items</span>
      </div>
    </div>
  </div>

  <div class="card span-4">
    <div class="kpi">
      <div>
        <div class="label">Computer sets in storage</div>
        <div class="num"><?= e((string)$computersStorage) ?></div>
        <span class="tag">Standby</span>
      </div>
    </div>
  </div>

  <div class="card span-4">
    <div class="kpi">
      <div>
        <div class="label">Critically damaged</div>
        <div class="num"><?= e((string)$computersCritical) ?></div>
        <span class="tag danger">Critical</span>
      </div>
    </div>
  </div>

  <div class="card span-12">
    <div class="label">Quick actions</div>
    <div class="actions" style="margin-top:10px">
      <a class="btn primary" href="<?= e(base_path('/laboratory_form.php')) ?>">Add Laboratory</a>
      <a class="btn primary" href="<?= e(base_path('/computer_form.php')) ?>">Add Computer</a>
      <a class="btn primary" href="<?= e(base_path('/maintenance_form.php')) ?>">Schedule Maintenance</a>
      <a class="btn" href="<?= e(base_path('/inventory_form.php')) ?>">Add Inventory Item</a>
    </div>
    <p class="pill" style="margin-top:14px">These totals update based on the records you add.</p>
  </div>

  <?php if ($labSlides): ?>
    <div class="card span-12">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <div>
          <div class="label">Laboratory spotlight</div>
          <div class="pill" style="margin-top:8px">Scrolls through your laboratories</div>
        </div>
      </div>
      <div class="lab-carousel" data-lab-carousel>
        <div class="lab-carousel-track">
          <?php foreach ($labSlides as $i => $lab): ?>
            <article class="lab-slide<?= $i === 0 ? ' is-active' : '' ?>">
              <div class="lab-slide-media">
                <?php if (!empty($lab['image_path'])): ?>
                  <img src="<?= e(base_path((string)$lab['image_path'])) ?>" alt="<?= e((string)$lab['name']) ?>" />
                <?php else: ?>
                  <div class="lab-slide-placeholder">
                    <span class="pill">No image</span>
                  </div>
                <?php endif; ?>
              </div>
              <div class="lab-slide-body">
                <h2 class="lab-slide-title"><?= e((string)$lab['name']) ?></h2>
                <p class="lab-slide-meta">
                  <?= e((string)($lab['location'] ?? '')) ?>
                  <?= (string)$lab['location'] !== '' ? ' · ' : '' ?>
                  <span class="tag<?= $lab['status'] === 'in_use' ? ' ok' : '' ?>"><?= e((string)$lab['status']) ?></span>
                </p>
                <div class="actions" style="margin-top:10px">
                  <a class="btn primary" href="<?= e(base_path('/laboratory.php?id=' . (int)$lab['id'])) ?>">View laboratory</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div class="lab-carousel-dots">
          <?php foreach ($labSlides as $i => $_): ?>
            <button type="button" class="lab-dot<?= $i === 0 ? ' is-active' : '' ?>" data-index="<?= (int)$i ?>"></button>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

