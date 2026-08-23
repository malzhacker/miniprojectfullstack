# KidZania e-Ticketing System

Mini Project 1 for **DFP40443 Full Stack Web Development**. This is a simple PHP and MySQL customer ticket-booking system based on the supplied assignment brief.

## Main features

- Customer registration with PHP and JavaScript validation
- Secure password hashing and verification
- Login using session, customer role and optional remembered-username cookie
- Booking form with session user information and KidZania ticket rates
- Server-side array and reusable function for total price calculation
- Confirmation page before data is saved
- Booking history with edit, delete and print actions
- One-day edit constraint
- Printable e-ticket layout
- Prepared statements, CSRF tokens, output escaping and ownership checks
- 30-minute inactive-session timeout

## Project structure

```text
miniprojectfullstack/
├── assets/
│   ├── css/style.css
│   └── js/validation.js
├── database/kidzania_db.sql
├── includes/
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── config.php
├── index.php
├── register.php
├── login.php
├── booking.php
├── confirm_booking.php
├── booking_history.php
├── edit_booking.php
└── print_ticket.php
```

`config.php` contains the database and session setup. Logout is handled by `login.php`, while deletion is handled by `booking_history.php`, keeping related actions together.

## Requirements

- PHP 8.1 or newer with the `mysqli` extension
- MySQL 8.0.16+ or MariaDB 10.4+
- Apache (XAMPP is suitable)
- Internet access for the pinned Bootstrap and Google Fonts CDN files

## Setup using XAMPP

1. Start **Apache** and **MySQL** in XAMPP.
2. Copy the project folder into `C:/xampp/htdocs/`.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Choose **Import**, then select `database/kidzania_db.sql`.
5. Check `config.php`. The default XAMPP details are already used:
   - Host: `localhost`
   - User: `root`
   - Password: empty
   - Database: `kidzania_eticketing`
6. Open the project URL under `http://localhost/` in a browser.
7. Register a new account before testing login and bookings.

## Alternative database configuration

The connection can also use environment variables: `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME`. If they are not present, the XAMPP defaults above are used. The SQL file uses `CREATE TABLE IF NOT EXISTS`, so importing it again does not deliberately remove existing accounts or bookings.

## Development and deployment notes

- Plain HTTP is acceptable only for the local `localhost` classroom demo. Use HTTPS for any LAN or public deployment so passwords and session cookies are encrypted in transit.
- The session and remembered-username cookies automatically use the `Secure` flag when PHP detects HTTPS.
- Bootstrap 5.3.3 and Google Fonts are loaded from CDNs. Download and serve them locally if the demonstration computer has no internet connection.

## Suggested demonstration flow

1. Register an account and show the successful redirect.
2. Log in and explain `password_verify()`, session data and the username cookie.
3. Select a date, category and quantity; show the automatic total.
4. Proceed to the confirmation page and save the booking.
5. Open booking history, then demonstrate edit, delete confirmation and print ticket.
6. Explain that users cannot view another customer's ticket because every query checks both booking ID and session user ID.

## Ticket rates

| Category | Price |
|---|---:|
| Infant (under 2 years) | Free |
| Toddler (2 to 3 years) | RM 41.00 |
| Kid (4 to 17 years) | RM 85.00 |
| Adult (18 years and above) | RM 47.00 |
| Senior Citizen (60 years and above) | RM 35.00 |
| Disabled (OKU) | RM 35.00 |

> This is an educational mini project and does not process real payments.
