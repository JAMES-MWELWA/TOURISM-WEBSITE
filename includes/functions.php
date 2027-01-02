<?php
declare(strict_types=1);

require_once __DIR__ . '/../Config/database.php';

function start_app_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        session_start([
            'cookie_httponly' => true,
            'cookie_secure' => $isHttps,
            'cookie_samesite' => 'Lax',
            'use_strict_mode' => true,
        ]);
    }
}

function current_role(): ?string
{
    start_app_session();
    $role = $_SESSION['user_role'] ?? null;

    return is_string($role) ? $role : null;
}

function destroy_app_session(): void
{
    start_app_session();
    $_SESSION = [];

    // Remove the browser cookie as well as the server-side session data.
    if (ini_get('session.use_cookies')) {
        $cookieParameters = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $cookieParameters['path'],
            'domain' => $cookieParameters['domain'],
            'secure' => $cookieParameters['secure'],
            'httponly' => $cookieParameters['httponly'],
            'samesite' => $cookieParameters['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

function redirect_to(string $location): void
{
    header('Location: ' . $location, true, 302);
    exit;
}

function redirect_for_role(string $role): string
{
    if ($role === 'admin') {
        return '/Display-main%20web/system%20admin.php';
    }
    if ($role === 'user') {
        return '/Display-main%20web/user%20dashboard.php';
    }

    return '/Display-main%20web/index-main.php';

}

function csrf_token(): string
{
    start_app_session();

    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function is_valid_csrf_token(string $token): bool
{
    start_app_session();
    $sessionToken = $_SESSION['csrf_token'] ?? null;

    // Use a constant-time comparison for the submitted token.
    return is_string($sessionToken) && $sessionToken !== '' &&
        hash_equals($sessionToken, $token);
}

function login_user(string $email, string $password): bool
{
    $statement = db()->prepare(
        'SELECT user_id, first_name, last_name, password_hash, account_status,
                `user-role` AS user_role
         FROM users
         WHERE email = :email
         LIMIT 1'
    );
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    if ($user === false || $user['account_status'] !== 'active' ||
        !password_verify($password, $user['password_hash'])) {
        return false;
    }

    start_app_session();
    // Rotate the session ID after authentication to prevent session fixation.
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['user_role'] = (string) $user['user_role'];
    $_SESSION['user_name'] = trim($user['first_name'] . ' ' . $user['last_name']);

    return true;
}

function auth_audit(PDO $database, string $action, int $userId): void
{
    $statement = $database->prepare(
        'INSERT INTO audit_logs (user_id, action) VALUES (:user_id, :action)'
    );
    $statement->execute([
        'user_id' => $userId,
        'action' => $action,
    ]);
}
