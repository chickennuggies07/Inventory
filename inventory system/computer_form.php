<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/db.php';
require_once __DIR__ . '/lib/util.php';

$title = 'Computer';
$page_heading = 'Computer';
$active = 'computers';
require __DIR__ . '/partials/layout_top.php';

$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$prefLabId = $id <= 0 ? (int)($_GET['laboratory_id'] ?? 0) : 0;

$labs = $pdo->query('SELECT id, name FROM laboratories ORDER BY name ASC')->fetchAll();

$data = [
    'asset_tag' => '',
    'laboratory_id' => '',
    'status' => 'storage',
    'brand' => '',
    'model' => '',
    'serial_no' => '',
    'acquired_date' => '',
    'mouse' => '',
    'mouse_spec' => '',
    'mouse_serial' => '',
    'keyboard' => '',
    'keyboard_spec' => '',
    'keyboard_serial' => '',
    'avr' => '',
    'avr_spec' => '',
    'avr_serial' => '',
    'system_unit' => '',
    'system_unit_spec' => '',
    'system_unit_serial' => '',
    'monitor' => '',
    'monitor_spec' => '',
    'monitor_serial' => '',
    'others' => '',
    'others_spec' => '',
    'notes' => '',
];

if ($id <= 0 && $prefLabId > 0) {
    $data['laboratory_id'] = (string)$prefLabId;
}

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM computers WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $data['asset_tag'] = (string)$row['asset_tag'];
        $data['laboratory_id'] = $row['laboratory_id'] === null ? '' : (string)$row['laboratory_id'];
        $data['status'] = (string)$row['status'];
        $data['brand'] = (string)($row['brand'] ?? '');
        $data['model'] = (string)($row['model'] ?? '');
        $data['serial_no'] = (string)($row['serial_no'] ?? '');
        $data['acquired_date'] = (string)($row['acquired_date'] ?? '');
        $data['mouse'] = (string)($row['mouse'] ?? '');
        $data['mouse_spec'] = (string)($row['mouse_spec'] ?? '');
        $data['mouse_serial'] = (string)($row['mouse_serial'] ?? '');
        $data['keyboard'] = (string)($row['keyboard'] ?? '');
        $data['keyboard_spec'] = (string)($row['keyboard_spec'] ?? '');
        $data['keyboard_serial'] = (string)($row['keyboard_serial'] ?? '');
        $data['avr'] = (string)($row['avr'] ?? '');
        $data['avr_spec'] = (string)($row['avr_spec'] ?? '');
        $data['avr_serial'] = (string)($row['avr_serial'] ?? '');
        $data['system_unit'] = (string)($row['system_unit'] ?? '');
        $data['system_unit_spec'] = (string)($row['system_unit_spec'] ?? '');
        $data['system_unit_serial'] = (string)($row['system_unit_serial'] ?? '');
        $data['monitor'] = (string)($row['monitor'] ?? '');
        $data['monitor_spec'] = (string)($row['monitor_spec'] ?? '');
        $data['monitor_serial'] = (string)($row['monitor_serial'] ?? '');
        $data['others'] = (string)($row['others'] ?? '');
        $data['others_spec'] = (string)($row['others_spec'] ?? '');
        $data['notes'] = (string)($row['notes'] ?? '');
    } else {
        flash_set('error', 'Computer not found.');
        redirect(base_path('/computers.php'));
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['asset_tag'] = trim((string)($_POST['asset_tag'] ?? ''));
    $data['laboratory_id'] = (string)($_POST['laboratory_id'] ?? '');
    $data['status'] = (string)($_POST['status'] ?? 'storage');
    $data['brand'] = trim((string)($_POST['brand'] ?? ''));
    $data['model'] = trim((string)($_POST['model'] ?? ''));
    $data['serial_no'] = trim((string)($_POST['serial_no'] ?? ''));
    $data['acquired_date'] = (string)($_POST['acquired_date'] ?? '');
    $data['mouse'] = trim((string)($_POST['mouse'] ?? ''));
    $data['mouse_spec'] = trim((string)($_POST['mouse_spec'] ?? ''));
    $data['mouse_serial'] = trim((string)($_POST['mouse_serial'] ?? ''));
    $data['keyboard'] = trim((string)($_POST['keyboard'] ?? ''));
    $data['keyboard_spec'] = trim((string)($_POST['keyboard_spec'] ?? ''));
    $data['keyboard_serial'] = trim((string)($_POST['keyboard_serial'] ?? ''));
    $data['avr'] = trim((string)($_POST['avr'] ?? ''));
    $data['avr_spec'] = trim((string)($_POST['avr_spec'] ?? ''));
    $data['avr_serial'] = trim((string)($_POST['avr_serial'] ?? ''));
    $data['system_unit'] = trim((string)($_POST['system_unit'] ?? ''));
    $data['system_unit_spec'] = trim((string)($_POST['system_unit_spec'] ?? ''));
    $data['system_unit_serial'] = trim((string)($_POST['system_unit_serial'] ?? ''));
    $data['monitor'] = trim((string)($_POST['monitor'] ?? ''));
    $data['monitor_spec'] = trim((string)($_POST['monitor_spec'] ?? ''));
    $data['monitor_serial'] = trim((string)($_POST['monitor_serial'] ?? ''));
    $data['others'] = trim((string)($_POST['others'] ?? ''));
    $data['others_spec'] = trim((string)($_POST['others_spec'] ?? ''));
    $data['notes'] = trim((string)($_POST['notes'] ?? ''));

    $validStatus = ['in_use','under_maintenance','storage','critically_damaged'];
    $labId = $data['laboratory_id'] !== '' ? (int)$data['laboratory_id'] : null;
    $acquired = $data['acquired_date'] !== '' ? $data['acquired_date'] : null;

    if ($data['asset_tag'] === '') {
        flash_set('error', 'Asset tag is required.');
    } elseif (!in_array($data['status'], $validStatus, true)) {
        flash_set('error', 'Invalid status.');
    } else {
        try {
            if ($id > 0) {
                $stmt = $pdo->prepare("
                  UPDATE computers
                  SET asset_tag = ?, laboratory_id = ?, status = ?, brand = ?, model = ?, serial_no = ?, acquired_date = ?,
                      mouse = ?, mouse_spec = ?, mouse_serial = ?, keyboard = ?, keyboard_spec = ?, keyboard_serial = ?,
                      avr = ?, avr_spec = ?, avr_serial = ?,
                      system_unit = ?, system_unit_spec = ?, system_unit_serial = ?,
                      monitor = ?, monitor_spec = ?, monitor_serial = ?,
                      others = ?, others_spec = ?, notes = ?
                  WHERE id = ?
                ");
                $stmt->execute([
                    $data['asset_tag'],
                    $labId,
                    $data['status'],
                    $data['brand'] ?: null,
                    $data['model'] ?: null,
                    $data['serial_no'] ?: null,
                    $acquired,
                    $data['mouse'] ?: null,
                    $data['mouse_spec'] ?: null,
                    $data['mouse_serial'] ?: null,
                    $data['keyboard'] ?: null,
                    $data['keyboard_spec'] ?: null,
                    $data['keyboard_serial'] ?: null,
                    $data['avr'] ?: null,
                    $data['avr_spec'] ?: null,
                    $data['avr_serial'] ?: null,
                    $data['system_unit'] ?: null,
                    $data['system_unit_spec'] ?: null,
                    $data['system_unit_serial'] ?: null,
                    $data['monitor'] ?: null,
                    $data['monitor_spec'] ?: null,
                    $data['monitor_serial'] ?: null,
                    $data['others'] ?: null,
                    $data['others_spec'] ?: null,
                    $data['notes'] ?: null,
                    $id,
                ]);
                flash_set('success', 'Computer updated.');
            } else {
                $stmt = $pdo->prepare("
                  INSERT INTO computers (
                    asset_tag, laboratory_id, status, brand, model, serial_no, acquired_date,
                    mouse, mouse_spec, mouse_serial, keyboard, keyboard_spec, keyboard_serial,
                    avr, avr_spec, avr_serial,
                    system_unit, system_unit_spec, system_unit_serial,
                    monitor, monitor_spec, monitor_serial,
                    others, others_spec,
                    notes
                  )
                  VALUES (
                    ?, ?, ?, ?, ?, ?, ?,
                    ?, ?, ?, ?, ?, ?,
                    ?, ?, ?,
                    ?, ?, ?,
                    ?, ?, ?,
                    ?, ?,
                    ?
                  )
                ");
                $stmt->execute([
                    $data['asset_tag'],
                    $labId,
                    $data['status'],
                    $data['brand'] ?: null,
                    $data['model'] ?: null,
                    $data['serial_no'] ?: null,
                    $acquired,
                    $data['mouse'] ?: null,
                    $data['mouse_spec'] ?: null,
                    $data['mouse_serial'] ?: null,
                    $data['keyboard'] ?: null,
                    $data['keyboard_spec'] ?: null,
                    $data['keyboard_serial'] ?: null,
                    $data['avr'] ?: null,
                    $data['avr_spec'] ?: null,
                    $data['avr_serial'] ?: null,
                    $data['system_unit'] ?: null,
                    $data['system_unit_spec'] ?: null,
                    $data['system_unit_serial'] ?: null,
                    $data['monitor'] ?: null,
                    $data['monitor_spec'] ?: null,
                    $data['monitor_serial'] ?: null,
                    $data['others'] ?: null,
                    $data['others_spec'] ?: null,
                    $data['notes'] ?: null,
                ]);
                flash_set('success', 'Computer created.');
            }
            redirect(base_path('/computers.php'));
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'Duplicate')) {
                flash_set('error', 'Asset tag already exists.');
            } else {
                flash_set('error', 'Database error: ' . $e->getMessage());
            }
        }
    }
}
?>

<div class="card">
  <form method="post">
    <div class="form-row">
      <div>
        <label for="asset_tag">Asset Tag *</label>
        <input id="asset_tag" name="asset_tag" value="<?= e($data['asset_tag']) ?>" required />
      </div>
      <div>
        <label for="laboratory_id">Laboratory</label>
        <select id="laboratory_id" name="laboratory_id">
          <option value="">— None —</option>
          <?php foreach ($labs as $l): ?>
            <option value="<?= (int)$l['id'] ?>" <?= $data['laboratory_id'] === (string)$l['id'] ? 'selected' : '' ?>>
              <?= e((string)$l['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="form-row" style="margin-top:12px">
      <div>
        <label for="status">Status</label>
        <select id="status" name="status">
          <?php foreach (['in_use','under_maintenance','storage','critically_damaged'] as $s): ?>
            <option value="<?= e($s) ?>" <?= $data['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="acquired_date">Acquired Date</label>
        <input id="acquired_date" name="acquired_date" type="date" value="<?= e($data['acquired_date']) ?>" />
      </div>
    </div>

    <div class="form-row" style="margin-top:12px">
      <div>
        <label for="brand">Brand</label>
        <input id="brand" name="brand" value="<?= e($data['brand']) ?>" />
      </div>
      <div>
        <label for="model">Model</label>
        <input id="model" name="model" value="<?= e($data['model']) ?>" />
      </div>
    </div>

    <div class="form-row" style="margin-top:12px">
      <div>
        <label for="serial_no">Serial No.</label>
        <input id="serial_no" name="serial_no" value="<?= e($data['serial_no']) ?>" />
      </div>
      <div>
        <label for="notes">Notes</label>
        <input id="notes" name="notes" value="<?= e($data['notes']) ?>" />
      </div>
    </div>

    <div class="card" style="margin-top:14px">
      <div class="pill">Equipment & Specifications</div>

      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="mouse">Mouse</label>
          <input id="mouse" name="mouse" value="<?= e($data['mouse']) ?>" placeholder="e.g., Logitech M185" />
        </div>
        <div>
          <label for="mouse_spec">Mouse Specification</label>
          <input id="mouse_spec" name="mouse_spec" value="<?= e($data['mouse_spec']) ?>" placeholder="e.g., wireless, 1000DPI" />
        </div>
      </div>
      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="mouse_serial">Mouse serial no.</label>
          <input id="mouse_serial" name="mouse_serial" value="<?= e($data['mouse_serial']) ?>" placeholder="Serial number" />
        </div>
        <div></div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="keyboard">Keyboard</label>
          <input id="keyboard" name="keyboard" value="<?= e($data['keyboard']) ?>" placeholder="e.g., A4Tech KK-3330" />
        </div>
        <div>
          <label for="keyboard_spec">Keyboard Specification</label>
          <input id="keyboard_spec" name="keyboard_spec" value="<?= e($data['keyboard_spec']) ?>" placeholder="e.g., USB, membrane" />
        </div>
      </div>
      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="keyboard_serial">Keyboard serial no.</label>
          <input id="keyboard_serial" name="keyboard_serial" value="<?= e($data['keyboard_serial']) ?>" placeholder="Serial number" />
        </div>
        <div></div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="avr">AVR</label>
          <input id="avr" name="avr" value="<?= e($data['avr']) ?>" placeholder="e.g., Secure 1000VA" />
        </div>
        <div>
          <label for="avr_spec">AVR Specification</label>
          <input id="avr_spec" name="avr_spec" value="<?= e($data['avr_spec']) ?>" placeholder="e.g., 1000VA, 220V" />
        </div>
      </div>
      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="avr_serial">AVR serial no.</label>
          <input id="avr_serial" name="avr_serial" value="<?= e($data['avr_serial']) ?>" placeholder="Serial number" />
        </div>
        <div></div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="system_unit">System Unit</label>
          <input id="system_unit" name="system_unit" value="<?= e($data['system_unit']) ?>" placeholder="e.g., Dell OptiPlex 7050" />
        </div>
        <div>
          <label for="system_unit_spec">System Unit Specification</label>
          <input id="system_unit_spec" name="system_unit_spec" value="<?= e($data['system_unit_spec']) ?>" placeholder="e.g., i5/8GB/256GB SSD" />
        </div>
      </div>
      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="system_unit_serial">System unit serial no.</label>
          <input id="system_unit_serial" name="system_unit_serial" value="<?= e($data['system_unit_serial']) ?>" placeholder="Serial number" />
        </div>
        <div></div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="monitor">Monitor</label>
          <input id="monitor" name="monitor" value="<?= e($data['monitor']) ?>" placeholder="e.g., Dell P2419H" />
        </div>
        <div>
          <label for="monitor_spec">Monitor Specification</label>
          <input id="monitor_spec" name="monitor_spec" value="<?= e($data['monitor_spec']) ?>" placeholder="e.g., 24&quot; FHD IPS" />
        </div>
      </div>
      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="monitor_serial">Monitor serial no.</label>
          <input id="monitor_serial" name="monitor_serial" value="<?= e($data['monitor_serial']) ?>" placeholder="Serial number" />
        </div>
        <div></div>
      </div>

      <div class="form-row" style="margin-top:12px">
        <div>
          <label for="others">Others</label>
          <input id="others" name="others" value="<?= e($data['others']) ?>" placeholder="e.g., Headset / Webcam" />
        </div>
        <div>
          <label for="others_spec">Others Specification</label>
          <input id="others_spec" name="others_spec" value="<?= e($data['others_spec']) ?>" placeholder="e.g., 1080p / noise cancelling" />
        </div>
      </div>
    </div>

    <div class="actions" style="margin-top:14px">
      <button class="btn primary" type="submit"><?= $id > 0 ? 'Save changes' : 'Create computer' ?></button>
      <a class="btn" href="<?= e(base_path('/computers.php')) ?>">Back</a>
    </div>
  </form>
</div>

<?php require __DIR__ . '/partials/layout_bottom.php'; ?>

