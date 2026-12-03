# DIT Application Portal

A complete PHP/PostgreSQL application form for a DIT (Dar es Salaam Institute of Technology) admissions exercise. Applicants complete a responsive online form; the data is validated on the server, saved in PostgreSQL, and displayed in a staff dashboard.

Built with **PHP 8**, **PostgreSQL**, **HTML5**, **Bootstrap 5**, and **Tailwind CSS**.

## Features

- Responsive application form with six sections
- Client-side and server-side validation
- CSRF protection and prepared SQL statements
- Optional passport photo upload (JPG, PNG, WebP; max 2 MB)
- Unique application number (for example `DIT-2027-00001`)
- Confirmation page with printable summary
- Staff login and dashboard with search, programme/status filters and pagination
- Application detail page with admissions status updates
- Bootstrap + Tailwind with a custom design system

## Requirements

- XAMPP or any PHP 8.0+ server with `pdo_pgsql` enabled
- PostgreSQL 14 or newer (this project was tested with PostgreSQL 18)
- An internet connection for the Bootstrap, Bootstrap Icons, Google Fonts, and Tailwind CDN links
- No Composer or npm installation is required

## Setup

1. **Copy the project into your web root**

   Windows:
   ```
   C:\xampp\htdocs\dit-application
   ```

   Linux/macOS:
   ```
   /opt/lampp/htdocs/dit-application
   ```

2. **Start Apache** (or another PHP server). MySQL is no longer required.

3. **Start the local PostgreSQL cluster (port 5433)**

   The development cluster lives in `~/.pgapp/data` and does not touch the
   system PostgreSQL on port 5432. One-time initialization:

   ```
   /usr/lib/postgresql/18/bin/initdb -D ~/.pgapp/data -U postgres \
     --auth=trust --encoding=UTF8 --locale=C.utf8
   ```

   Set these values in `~/.pgapp/data/postgresql.conf`, replacing the home
   path with your own:

   ```
   listen_addresses = '127.0.0.1'
   port = 5433
   unix_socket_directories = '/home/your-user/.pgapp'
   ```

   Start and stop it with:

   ```
   /usr/lib/postgresql/18/bin/pg_ctl -D ~/.pgapp/data -l ~/.pgapp/server.log start
   /usr/lib/postgresql/18/bin/pg_ctl -D ~/.pgapp/data stop
   ```

   Check it with `pg_isready -h 127.0.0.1 -p 5433`.

4. **Create the database and application role**

   With the default settings in `config.php` (a user-owned cluster on port 5433):

   ```
   createdb -h "$HOME/.pgapp" -p 5433 -U postgres dit_applications
   psql -h "$HOME/.pgapp" -p 5433 -U postgres -d dit_applications -f database.pgsql.sql
   psql -h "$HOME/.pgapp" -p 5433 -U postgres -d dit_applications -c "
     CREATE ROLE dit_app LOGIN;
     GRANT CONNECT ON DATABASE dit_applications TO dit_app;
     GRANT USAGE ON SCHEMA public TO dit_app;
     GRANT SELECT, INSERT, UPDATE ON ALL TABLES IN SCHEMA public TO dit_app;
     GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA public TO dit_app;"
   ```

   The `dit_app` role is a non-superuser account used by the web app over
   TCP. Administrative `psql` commands use the cluster socket inside
   `~/.pgapp`, which is reachable only by your Linux user.

   For a system PostgreSQL cluster on the default port 5432, omit `-p 5433` and use the appropriate role:

   ```
   createdb -U postgres dit_applications
   psql -U postgres -d dit_applications -f database.pgsql.sql
   ```

   Then run the same `CREATE ROLE dit_app` / `GRANT` block shown above.

5. **Check the database settings**

   Open `config.php`. The default is PostgreSQL on port 5433:

   ```php
   define('DB_DRIVER', 'pgsql');
   define('DB_HOST', '127.0.0.1');
   define('DB_PORT', '5433');
   define('DB_NAME', 'dit_applications');
   define('DB_USER', 'dit_app');
   define('DB_PASS', '');
   ```

   Set `DB_PASS` if your PostgreSQL role requires a password. For a MySQL/MariaDB
   fallback, set `DB_DRIVER` to `mysql`, import `database.sql`, and use port 3306
   with your MySQL credentials.

6. **Make the photo folder writable**

   On Linux/macOS:

   ```
   chmod -R 775 uploads/photos
   ```

   On Windows, XAMPP normally allows writes to `htdocs`.

7. **Open the application**

   - Public form: <http://localhost/dit-application/>
   - Staff login: <http://localhost/dit-application/login.php>

   Default staff credentials:

   ```
   Username: admin
   Password: admin123
   ```

   Change these before using the site anywhere other than a local XAMPP demo.

## How the flow works

| Step | File | What happens |
| --- | --- | --- |
| 1 | `index.php` | Displays the form and any validation errors/old input |
| 2 | `submit.php` | Verifies CSRF, validates fields, checks the photo, and inserts the row using PDO prepared statements |
| 3 | `success.php` | Shows the application number and a printable summary |
| 4 | `login.php` | Staff authentication using a hashed password |
| 5 | `applications.php` | Dashboard with totals, search, filters and pagination |
| 6 | `application.php` | Full applicant record and status update form |

## Project structure

```
├── index.php               Public application form
├── submit.php              Form validation and database insert
├── success.php             Submission confirmation
├── login.php               Staff login
├── logout.php              Staff logout
├── applications.php        Staff dashboard
├── application.php         Staff application detail
├── config.php              Database and admin configuration
├── database.pgsql.sql      PostgreSQL schema (primary)
├── database.sql            MySQL/MariaDB schema (optional fallback)
├── assets/
│   ├── css/app.css         Custom Bootstrap/Tailwind design system
│   └── js/app.js           Validation, photo preview, copy and print helpers
├── includes/
│   ├── functions.php       Shared helpers and programme/region lists
│   ├── header.php          Shared page header and navigation
│   └── footer.php          Shared footer and scripts
└── uploads/photos/         Uploaded passport photos
```

## Customization

- **Programmes, regions, or contact details:** edit `includes/functions.php`.
- **Branding colors:** edit the CSS variables at the top of `assets/css/app.css`.
- **Admissions text and contact information:** edit `index.php` and `includes/footer.php`.
- **Admin password:** generate a new hash and replace `ADMIN_PASSWORD_HASH` in `config.php`:

  ```
  php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT), PHP_EOL;"
  ```

- **Database credentials:** edit the constants at the top of `config.php`.
- **Academic intake:** calculated automatically from the current date in `admission_intake_year()`. Adjust that function if your intake cycle is different.

## Security notes

This is an assignment-ready application, not a production admissions system. It includes the basics:

- PDO prepared statements for database writes and dashboard queries
- Server-side validation for every field
- Output escaping with `htmlspecialchars`
- CSRF tokens on every POST form
- Session-based admin authentication with `password_verify`
- Random upload filenames, MIME checks, and an `uploads/.htaccess` rule that blocks PHP execution
- The local PostgreSQL cluster listens on `127.0.0.1:5433` only; the web app uses the limited `dit_app` role, and superuser access is restricted to the socket inside `~/.pgapp`.

Before deploying publicly, change the default admin credentials, remove the demo credentials note in `login.php`, add rate limiting, configure HTTPS, add audit logging, and host the CSS/JS libraries locally instead of using CDNs.

## Troubleshooting

**"Database connection failed"**
: Start the PostgreSQL cluster with `pg_ctl`, create `dit_applications`, import
`database.pgsql.sql`, and check the credentials in `config.php`. The local
cluster listens on port 5433; the system PostgreSQL uses 5432.

**Photo upload fails**
: Confirm `uploads/photos` is writable and that PHP's `upload_max_filesize` and `post_max_size` allow files up to 2 MB.

**Styles or icons do not appear**
: The project uses CDN assets. Check your internet connection, or download Bootstrap, Bootstrap Icons, Google Fonts, and Tailwind CSS locally and update `includes/header.php`.

**Tailwind and Bootstrap conflict**
: Tailwind is configured with the `tw-` prefix and preflight disabled, so its utility classes do not overwrite Bootstrap classes. Use the `tw-` prefix for new Tailwind utilities.
