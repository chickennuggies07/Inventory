<?php
declare(strict_types=1);

require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/util.php';

logout_user();
redirect(base_path('/index.php'));

