<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
?>
<!-- Include this navigation only after the page verifies the admin role. -->
 <aside class="admin-sidebar">
    <h2>Admin Workspace</h2>
    <div class="divider"></div>
    <nav>
        <a href="../Display-main web/system admin.php">Dashboard</a>
        <a href="../modules/user-management.php">User Management</a>
        <a href="../modules/system management.php">System Management</a>
        <a href="../modules/Reports.php">Reports</a>
        <!-- Logout uses POST and a CSRF token so another site cannot trigger it. -->
        <form action="../Auth/log-out.php" method="post">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"
            >
            <div class="divider"></div>
            <button class="logout-button" type="submit">Logout &rarr;</button>
        </form>
    </nav>
 </aside>