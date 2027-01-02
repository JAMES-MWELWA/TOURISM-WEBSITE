<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$role = current_role();
header('Cache-Control: no-store, private');
redirect_to($role === null ? '/Display-main web/index-main.php' : redirect_for_role($role));