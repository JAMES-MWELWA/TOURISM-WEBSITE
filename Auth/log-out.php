<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/functions.php';

start_app_session();
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed.');
}
if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid session token.');
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
if (current_role() !== null) {
    try {
        require_once dirname(__DIR__, 2) . '/config/database.php';
        auth_audit(db(), 'logout', (int)$_SESSION['user_id']);
    } catch (Throwable $e) {
        // A database outage must never prevent logout.
        error_log('logout audit unavailable.');
    }
}
destroy_app_session();
header('Location: /Auth/login-page.php', true, 303);
exit;