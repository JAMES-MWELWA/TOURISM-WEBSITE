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
    <link rel="stylesheet" href="../Assets/style-admin.css">
    <title>System Admin Dashboard</title>
</head>
<body>
    <?php require __DIR__ . '/../includes/header.php'; ?>
    <?php require __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-section">
       <h2>Welcome to the System Admin Dashboard</h2>
       <p>Here you can manage users, view reports, and perform administrative tasks.</p>
    </section>
</body>
</html>