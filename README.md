# GameIDShop

## Run with Docker

1. Copy `.env.example` to `.env` and set `APP_KEY` to a persistent random key. For PowerShell:

   ```powershell
   $bytes = New-Object byte[] 32
   [Security.Cryptography.RandomNumberGenerator]::Create().GetBytes($bytes)
   "APP_KEY=base64:$([Convert]::ToBase64String($bytes))" | Set-Content .env
   ```

2. Start the app with `docker compose up -d --build`.
3. Open `http://localhost:8080`. MySQL schema is created automatically on the first startup.
4. Create an admin account (use a unique username):

   ```powershell
   $env:ADMIN_USERNAME = "shopadmin"
   $env:ADMIN_PASSWORD = "choose-a-long-password"
   docker compose exec -e ADMIN_USERNAME -e ADMIN_PASSWORD php php bin/create-admin.php
   Remove-Item Env:ADMIN_USERNAME
   Remove-Item Env:ADMIN_PASSWORD
   ```

The app uses `APP_KEY` to encrypt account delivery details. Keep it private and backed up; changing it makes existing delivery details unreadable. The database initialization script only runs for a new MySQL data volume. For an existing volume, apply `database/init/001_schema.sql` to the `gameidshop` database before using the app.

Customers register with a username and password, place orders for available accounts, and see delivery details after an admin marks the order completed. Payment verification is manual in **Admin → Payments**; no payment gateway or bank transfer integration is configured.

## Routes

- Storefront: `/` and `/products`
- Customer access: `/register`, `/login`, `/profile`, `/orders`
- Admin access: `/admin/login`
- Admin management: `/admin`, `/admin/categories`, `/admin/products`, `/admin/orders`, `/admin/payments`, `/admin/users`
