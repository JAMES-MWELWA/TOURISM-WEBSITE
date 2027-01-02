<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

start_app_session();
// Logout must be a form submission, not a link or image request.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed.');
}

$submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
    ? $_POST['csrf_token']
    : '';
// Reject logout requests that were not submitted from this site's form.
if (!is_valid_csrf_token($submittedToken)) {
    http_response_code(403);
    exit('Invalid session token.');
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$userId = $_SESSION['user_id'] ?? null;
if (is_int($userId) && current_role() !== null) {
    try {
        auth_audit(db(), 'logout', $userId);
    } catch (PDOException | RuntimeException $exception) {
        // A database/audit failure should not keep the user signed in.
        error_log('Logout audit error: ' . $exception->getMessage());
    }
}

destroy_app_session();
// Use 303 so the browser follows the POST with a GET to the login page.
header('Location: /Auth/login-page.php', true, 303);
exit;