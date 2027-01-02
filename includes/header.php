<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
start_app_session();

$userName = $_SESSION['user_name'] ?? 'User';
?>
<header class="dashboard-header">
    <a class="dashboard-brand" href="../Display-main%20web/index-main.php">Tiyende Tours</a>
    <span class="dashboard-header-user">
        Welcome, <?= htmlspecialchars((string) $userName, ENT_QUOTES, 'UTF-8') ?>
    </span>
</header>
