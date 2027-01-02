<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

start_app_session();
header('Cache-Control: no-store, private');

$role = current_role();
if ($role !== null) {
    redirect_to(redirect_for_role($role));
}

$email = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) && is_string($_POST['email'])
        ? trim($_POST['email'])
        : '';
    $password = isset($_POST['password']) && is_string($_POST['password'])
        ? $_POST['password']
        : '';
    $submittedToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        ? $_POST['csrf_token']
        : '';

    if (!is_valid_csrf_token($submittedToken)) {
        $error = 'Your session expired. Please try again.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        try {
            if (login_user(strtolower($email), $password)) {
                redirect_to(redirect_for_role(current_role() ?? 'user'));
            }

            $error = 'Email or password is incorrect, or the account is inactive.';
        } catch (PDOException | RuntimeException $exception) {
            error_log('Login error: ' . $exception->getMessage());
            $error = 'Login is temporarily unavailable. Please try again.';
        }
    }
}

$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="../Assets/style-login-page.css">
    <link rel="stylesheet" href="../Assets/style-main.css">
</head>
<body>
    <section class=" login-page">
      <div class="login-container">
        <h2>WELCOME BACK</h2>
        <p>Please enter your credentials to continue.</p>
        <form action="login-page.php" method="POST">
          <?php if ($error !== ''): ?>
            <p class="form-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
          <?php endif; ?>

          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
          
          <label for="email">Email:</label>
          <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" autocomplete="email" required>
          
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required>

          <a class="forgot-password-link" href="forgot-password.html">Forgot password?</a>
          
          <button type="submit">Login &rarr;</button>
          <p class="account-link">Don't have an account? <a href="create-account.html">Create one</a></p>
          <a class="btn btn-secondary1" href="../Display-main%20web/index-main.php">&larr; Back To Main page</a> 
        </form>
      </div>
    </section>
</body>
</html>