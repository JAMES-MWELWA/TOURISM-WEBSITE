<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require __DIR__ . '/../includes/header.php';

if (current_role() !== 'admin') {
    redirect_to('../Auth/login-page.php');
}
?>
<body>
    <section class="dashboard-section">
       <h2>Welcome to the System Admin Dashboard</h2>
       <p>Here you can manage users, view reports, and perform administrative tasks.</p>
       <div class="dashboard-actions">
           <a href="../modules/user-management.html" class="dashboard-button">User Management</a>
           <a href="../modules/Reports.html" class="dashboard-button">View Reports</a>
           <a href="../modules/system management.html" class="dashboard-button">System Management</a>
       </div>
    </section>
</body>
</html>