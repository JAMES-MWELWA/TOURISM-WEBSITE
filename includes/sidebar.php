<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
// Get the current page name from the request URI
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$currentPage = basename(rawurldecode(is_string($requestPath) ? $requestPath : '/'));

$navigationItems = [
    [
        'label' => 'Dashboard',
        'href' => '../Display-main%20web/system%20admin.php',
        'page' => 'system admin.php',
    ],
    [
        'label' => 'User Management',
        'href' => '../modules/user-management.php',
        'page' => 'user-management.php',
    ],
    [
        'label' => 'System Management',
        'href' => '../modules/system%20management.php',
        'page' => 'system management.php',
    ],
    [
        'label' => 'Reports',
        'href' => '../modules/Reports.php',
        'page' => 'Reports.php',
    ],
];
?>
<!-- Include this navigation only after the page verifies the admin role. -->
 <aside class="admin-sidebar">
    <h2>Admin Workspace</h2>
    <div class="divider"></div>
    <nav>
        <?php foreach ($navigationItems as $item): ?>
            <?php $isActive = $currentPage === $item['page']; ?>
            <a
                href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                class="sidebar-link<?= $isActive ? ' is-active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            ><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php endforeach; ?>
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