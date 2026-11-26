# BrightReach Digital — Digital Marketing Agency Website

A PHP + MySQL full-stack internship demonstration project. It includes a responsive public-facing agency website, a lead capture form, and a protected admin lead-management area.

## Features

- Responsive Home, About, Services, Portfolio and Contact pages
- JavaScript-enhanced navigation and client-side form checks
- Server-side validation and CSRF token on inquiry submission
- MySQL lead storage using PDO prepared statements
- Admin login with `password_hash()` / `password_verify()`
- Session-protected dashboard
- Search, status updates and delete actions for enquiries
- Dashboard counters and recent lead list

## Requirements

- PHP 8.0+ (8.1+ recommended), with PDO MySQL and mbstring extensions
- MySQL 5.7+ or MariaDB
- Apache (XAMPP is suitable for local evaluation)

## Run locally with XAMPP

1. Copy the `digital-marketing-agency` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/agency.sql` (or paste its contents into the SQL tab).
5. Check `config/database.php`. Default XAMPP settings are host `127.0.0.1`, database `digital_marketing_agency`, user `root`, blank password.
6. Open Command Prompt and run:

   ```bash
   cd C:\xampp\htdocs\digital-marketing-agency
   C:\xampp\php\php.exe scripts\create_admin.php admin "ChangeThisPassword123!"
   ```

   Choose your own strong password. The example is only a placeholder.
7. Visit `http://localhost/digital-marketing-agency/`.
8. Submit a test enquiry from Contact.
9. Visit `http://localhost/digital-marketing-agency/admin/login.php` and sign in with the admin username/password you created.
10. Confirm the enquiry appears in the admin area and in phpMyAdmin.

## Admin security

- Do not use the sample password in a public deployment.
- Use HTTPS and a dedicated, least-privilege database user in production.
- Keep database credentials in environment variables or outside the public web root.
- Delete `scripts/create_admin.php` after creating the first administrator.
- Do not commit production credentials, real customer data, or secrets to GitHub.
- Consider adding login rate limiting, email verification, privacy/retention controls and audit logging before real business use.

## Project structure

```text
digital-marketing-agency/
├── admin/                 # Login, dashboard, lead management, logout
├── assets/css/            # Responsive styling
├── assets/js/             # Frontend interactions and validation
├── config/                # Database connection
├── database/              # MySQL schema
├── includes/              # Shared PHP functions, header and footer
├── process/               # Reserved for future form handlers
├── scripts/               # One-time admin setup script
├── about.php
├── contact.php
├── index.php
├── portfolio.php
└── services.php
```

## GitHub and deployment notes

GitHub is useful for hosting the source code, but **GitHub Pages does not execute PHP and does not provide MySQL**. Therefore, a GitHub Pages URL cannot run this complete project.

- Push this folder to a GitHub repository for source-code review.
- To make the complete application live, use a PHP/MySQL host (for example, a PHP-capable shared host or a VPS) and configure its database credentials.
- If you use a platform such as Render, you will need a PHP-compatible deployment setup and a separately provisioned persistent MySQL database; the free static-site service is not sufficient.
- Do not advertise a live backend URL until you have deployed and tested it.

## Evaluation demo checklist

1. Open the homepage and explain the responsive layout.
2. Browse Services and Portfolio.
3. Submit a test lead using Contact.
4. Show the new row in phpMyAdmin.
5. Sign into the admin dashboard.
6. Search for the lead and change its status.
7. Explain how JavaScript, PHP, PDO and MySQL work together.

## Academic/demo note

BrightReach Digital, its agency copy and portfolio examples are fictional demonstration content. Replace the branding and sample content with your own work, and be prepared to explain and customize the code before presenting it as your internship project.
