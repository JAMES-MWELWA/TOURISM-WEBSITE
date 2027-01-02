<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="../Assets/style-login-page.css">
    <link rel="stylesheet" href="../Assets/style-main.css">
</head>
<body>
    <section class="create-account-section">
     <div class="create-account-container">
        <h1>Create Account</h1>
        <p>Fill in the details below to create your account.</p>
        <form>
            <input type="text" placeholder="First Name" required>
            <input type="text" placeholder="Last Name" required>
            <input type="email" placeholder="Email" required>
            <input type="password" placeholder="Password" required>
            <button  type="submit">Create Account</button>
            <a class="btn btn-secondary1" href="../Auth/login-page.php">&larr; Back To Login page</a>
        </form>
     </div>
    </section>
</body>
</html>