<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

if (current_role() !== 'admin') {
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
    <title>Reports</title>
</head>
<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <?php require __DIR__ . '/../includes/sidebar.php'; ?>
    <div class="reports-section">
        <h2>Reports</h2>
        <p>Here you can view various reports related to the system.</p>
    </div>
</body>
</html>