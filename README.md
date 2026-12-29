# GYMRAT

A small PHP and MySQL fitness dashboard with account sign-in, Facebook OAuth, BMI check-ins, and saved reading history.

## Run locally with XAMPP

1. Start Apache and MySQL from the XAMPP control panel.
2. Open `http://localhost/phpmyadmin` and import `schema.sql` into the `gymrat_db` database.
3. Copy `config/config.local.example.php` to `config/config.local.php` and update the values if your local setup differs. The defaults expect MySQL on `127.0.0.1:3306`, database `gymrat_db`, user `root`, and an empty password.
4. Serve this folder from Apache, or from this project folder run `php -S localhost:8000` and open `http://localhost:8000`. If you use the standard XAMPP Apache document root, copy the project to `C:\xampp\htdocs\gymrat` first.

The login screen reads the account type from the `users` row matching the submitted email, so people no longer choose Admin, Staff, or Member on the sign-in page. New accounts are created as members. To promote an account, update its `users.role` value in phpMyAdmin. If `gymrat_db` already exists, select it in phpMyAdmin, import `schema-upgrade-features.sql`, then import the latest `schema.sql`. Also import `schema-upgrade-workout-schedule.sql` and `schema-upgrade-shop-image.sql` so existing databases get the workout schedule and product image fields. The upgrades add missing fields safely; the main schema creates the membership, payment, attendance, workout, goal, weight progress, food, and shop tables. These imports are safe to repeat.

For example, to enable the admin screens for `admin@gmail.com`, select `gymrat_db`, open the **SQL** tab, and run:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@gmail.com';
```

Then log out and sign in again as **Admin**. The account must have the `admin` role before it can create membership plans or use the other admin-only tools.

The admin and staff screens have working forms for member accounts, memberships, payments, attendance, workout plans, and shop sales. Admins can also create membership plans, staff accounts, products, and food recommendations. When an admin registers a member, they can assign an active Monthly, Quarterly, or Annual plan, which creates the membership record and calculates its end date automatically. Admins and staff can add or renew memberships for existing members from the Membership page. Shop products can include a JPG, PNG, WEBP, or GIF photo up to 5 MB. Members can add goals, weight check-ins, and personal workout plans with a name, focus, schedule, and duration. Fitness Progress uses the check-in day and weight only; BMI Reader remains its own section.

## Laravel and Bootstrap framework app

The Laravel 13 app is in `framework/` and uses the same `gymrat_db` database and account roles. Bootstrap 5.3 is stored locally in `framework/public/css` and `assets/vendor`, so the app does not need a CDN connection to load the styles.

With MySQL running, start the Laravel app in a second terminal:

```powershell
cd C:\xampp\gymrat\framework
C:\xampp\php\php.exe artisan serve --host=0.0.0.0 --port=8001
```

On this PC open `http://localhost:8001`. On a phone connected to the same Wi-Fi, open `http://192.168.100.129:8001`. If the PC's Wi-Fi IP changes, update `APP_URL` in `framework/.env` and use the new address. Use the same database account as the current GYMRAT app. The existing `schema.sql` owns the shared database structure, so do not run Laravel's default migrations against `gymrat_db`. Members can open **My Workout Plans** from the sidebar to add and view their personal plans; the schedule field is stored in `workout_plans.schedule`.

If Apache serves the project at `http://localhost/gymrat`, set `app_url` in `config/config.php` to `http://localhost/gymrat` so links and the Facebook callback URL match.

## Facebook login

Set `app_id` and `app_secret` in `config/config.local.php`, or set `GYMRAT_FACEBOOK_APP_ID` and `GYMRAT_FACEBOOK_APP_SECRET` in the PHP process environment. Set the app URL to the URL where this project is served. Add this exact callback URL to the Meta app's valid OAuth redirect URIs:

`<app_url>/auth/facebook-callback.php`

The Graph API version defaults to `v27.0` and can be changed with `GYMRAT_FACEBOOK_GRAPH_VERSION`. PHP's cURL extension must be enabled. Facebook sign-in stores the Facebook app-scoped ID, name, and available email; it does not save the access token.

## BMI reader

BMI is calculated as weight in kilograms divided by height in metres squared. The reader labels the adult reference ranges and saves each check-in to the signed-in user's history. Interpretation for people under 20 is age- and sex-specific, so the adult category labels should not be used for them.
