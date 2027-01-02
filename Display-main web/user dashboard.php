<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

if (current_role() !== 'user') {
    redirect_to('../Auth/login-page.php');
}
?>
<?php require __DIR__ . '/../includes/header.php'; ?>
<body>
    <section class="dashboard-section">
       <h2>Welcome to the User Dashboard</h2>
       <p>Here you can manage your account, view your profile, and perform user-specific tasks.</p>

    </section>
</body>
</html>