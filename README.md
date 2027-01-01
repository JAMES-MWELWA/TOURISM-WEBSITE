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
│   ├── login-page.html                      # contains the html for the login page.
│   └── log-out.html
|   └── create-account.html
|   └── forgot-password.html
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
│   ├── system management.html
│   └── user-management.html
└── README.md
```

## Public card ratings

The package and accommodation cards load average ratings and review counts from MySQL. Visitors can submit a name and a 1–5 rating without signing in.

1. Import `database/schema.sql` into MySQL to create the `card_reviews` table.
2. Set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` in the environment used by PHP (`DB_NAME` should be `Tourism_website` if you use the provided schema).
3. From the project root, start PHP's development server with `php -S localhost:8000`.
4. Open `http://localhost:8000/Display-main%20web/index-main.html`. The page must be served through PHP/HTTP, not opened directly as a local file.
