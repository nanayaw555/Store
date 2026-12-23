# ICEMAN STORE

A lightweight PHP 8.1+ / MySQL eFootball-inspired storefront and account-listing marketplace.

## Included
- Responsive dark/ice-blue football gaming storefront
- Product catalogue and order requests
- Seller account listings with multiple screenshot uploads
- Direct MTN MoMo payment instructions, transaction reference and proof upload
- Admin login and dashboard for products, listings, orders and manual payment review
- Demo browser-only love button
- CSRF protection, password hashing, prepared SQL statements and upload validation

## Important boundaries
This is a starter implementation, not a live payment gateway or 3-Bit integration.
MoMo payments are manual: the customer submits a reference and screenshot; an admin must independently verify the transaction in the MoMo account before marking it verified. A screenshot alone is not proof of payment.
The 3-Bit provider has not been identified, so the bot is represented only by a clearly labelled integration placeholder. Supply the exact provider and official API documentation before connecting it.
Do not collect game-account passwords, OTPs, recovery codes or other credentials. Account transfers must comply with the game's current terms and applicable law.

## Requirements
- PHP 8.1+
- `pdo_mysql`, `fileinfo`
- MySQL 8+ or MariaDB
- Web server document root set to `public/`

## Setup
1. Create a database, e.g. `iceman_store`.
2. Import `database/schema.sql`.
3. Copy `.env.example` to `.env` in the project root.
4. Update DB settings and MoMo display details. Keep `.env` outside the public web root.
5. Generate an admin hash:
   ```bash
   php -r "echo password_hash('Choose-A-Strong-Password', PASSWORD_DEFAULT), PHP_EOL;"
   ```
   Put the result in `ADMIN_PASSWORD_HASH`. Set `ADMIN_USERNAME`.
6. Create writable upload directories:
   ```bash
   mkdir -p storage/uploads/payments storage/uploads/listings
   chmod -R 750 storage
   ```
7. Run from the project root:
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
8. Visit `http://127.0.0.1:8000`. Admin login: `/admin-login.php`.

## Production checklist
- Use HTTPS and a real production web server.
- Use a strong random `APP_KEY`, unique DB user/password and strong admin password.
- Keep `.env`, logs, backups and uploads outside the public web root where possible.
- Configure web-server rules to prevent script execution in upload directories.
- Add rate limiting, audit logging, admin password reset, secure session cookie settings and backups.
- Verify MoMo transfers independently in the official account/app before approving orders.
- Do not store game-account passwords or promise automatic delivery.
- 3-Bit automation is not active until its exact provider and official API docs are supplied.
