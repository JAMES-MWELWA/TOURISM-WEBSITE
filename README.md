# Tourism Website

## Project structure

```text
TOURISM WEBSITE/
├── Assets/                                        
│   ├── app.JS                               # controls the popup and animation change on the home page.
│   ├── style-admin.css                      # controls the css for admin page.
│   ├── style-login-page.css                 # controls the css for login, create account page.     
│   └── style-main.                          # controls ths css for the index-main and the buttons
├── Auth/
│   ├── login-page.php                     # contains the html for the login page.
│   └── log-out.php
|   └── create-account.php
|   └── forgot-password.php
├── database/
│   └── schema.sql
├── Display-main web/
│   ├── index-main.html
│   └── system admin.html
├── images/
│   ├── campsite's.webp
│   ├── hotel 2.webp
│   ├── landmarksh.jpg
│   ├── lodges.webp
│   ├── Lower Zambezi Canoeing.webp
│   ├── south-luangwa-safari.jpg
│   └── victoria falls.jpg
├── includes/
│   ├── function.php
│   └── sidebar.php
├── modules/
│   ├── Reports.html
│   ├── system management.php
│   └── user-management.php
└── README.md
```

## Public card ratings

The package and accommodation cards load average ratings and review counts from MySQL. Visitors can submit a name and a 1–5 rating without signing in.

1. Import `database/schema.sql` into MySQL to create the `card_reviews` table.
2. Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` in the environment used by PHP (`DB_NAME` should be `Tourism_website` if you use the provided schema).
3. From the project root, start PHP's development server with `php -S localhost:8000`.
4. Open `http://localhost:8000/Display-main%20web/index-main.html`. The page must be served through PHP/HTTP, not opened directly as a local file.

## User sign-in

The login page is `Auth/login-page.php` and uses the PDO connection in `Config/databsae.php`. To sign in, a user must already have a row in `users`, an `active` account status, and a `password_hash` created with PHP's `password_hash()` function. The `user` role returns to the public site; the `admin` role opens the admin dashboard. The current create-account page is still static and does not create database users.

## how to test database connection 
step1: create databse connection folder/file name `config/database.php`
step2: add the code in folder/file `config/database.php`
STEP3: create file called `test-db.php`  and add this code
 <?php
require_once __DIR__ . '/Config/databsae.php';

try {
    $pdo = db();
    $pdo->query('SELECT 1');
    echo 'Database connection successful.';
} catch (Throwable $error) {
    echo 'Connection failed: ' . htmlspecialchars($error->getMessage());
}
step4: run `php -S localhost:8000`
step5: open browser and run `http://localhost:8000/test-db.php`

## how to add testeing account
create a file called "create-user.php" this to test login
<?php

require_once __DIR__ . "/config/database.php";

$sql = "SELECT user_id, first_name, last_name, email,
               contact, account_status, `user-role`, created_at
        FROM users";

$stmt = $pdo->query($sql);

$users = $stmt->fetchAll();

foreach ($users as $user) {

    echo $user['first_name'] . " ";
    echo $user['last_name'] . " - ";
    echo $user['email'] . "<br>";

}
