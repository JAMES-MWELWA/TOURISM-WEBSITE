<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

if (current_role() !== 'admin'and current_role() !== 'user') {
    redirect_to('../Auth/login-page.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Assets/style-main.css">
    <link rel="stylesheet" href="../Assets/style-admin.css">
    <title>User Management</title>
</head>
<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <?php require __DIR__ . '/../includes/sidebar.php'; ?>
    <div class="user-management-section">
        <h2>User Management</h2>
        <p>Manage user booking and request information here.</p>
    </div>
</body>
</html>