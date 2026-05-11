<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/util.php';

// Backwards/alternate route: keep a dedicated URL that points to the real page.
redirect(base_path('/maintenance.php'));

