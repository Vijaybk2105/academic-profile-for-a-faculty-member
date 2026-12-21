# Academic Profile Website for a Faculty Member

**Project Topic 54:** Multi-page academic profile website for a faculty member containing Home, Resume, Bio-Data, Publications, Patents, Achievements, and Contact pages with a PHP & SQLite enquiry form.

- **Student Name:** Vijay Bharadwaj K
- **USN:** 1EP24CS173
- **Note:** Faculty personal details, portrait, publications, patents, and achievements are clearly labelled **demonstration data** for academic project purposes.

## Features

- **Modern Academic UI:** Deep navy, crisp white, soft grey, and gold color palette with Poppins + Inter typography, inline SVG icons, subtle scroll-reveal animations, and full mobile responsiveness.
- **SQLite-Backed Content:** `publications`, `patents`, `achievements`, and `enquiries` tables using PHP **PDO** with prepared statements, constraints, indexes, and non-destructive schema migration.
- **Search & Filtering:** Live client-side + progressive GET fallback search and filters on Publications (keyword, category, year), Patents (keyword, status), and Achievements (category).
- **Print-Friendly CV & Bio-Data:** Dedicated `@media print` styling for A4 PDF export via the built-in Print button.
- **Secure PHP Enquiry Form:** CSRF protection, honeypot field, server-side validation, duplicate-submission check, PRG (Post/Redirect/Get) flow, sticky preserved values on validation errors, and hardened security headers / CSP.
- **Protected Database Files:** `.htaccess`, `router.php`, and `.gitignore` prevent direct web exposure or committing private enquiry databases.

## Running Locally

### Prerequisites
- PHP 8.1+ with `pdo_sqlite` enabled (`extension=pdo_sqlite` in `php.ini`).

### Option 1: One-command launch script (Recommended on Windows)
```powershell
.\start-server.ps1
```
Or double-click `start-server.bat`. Both scripts automatically initialize SQLite, enable `pdo_sqlite`, and launch with `router.php`.

### Option 2: Using default PHP configuration (when `pdo_sqlite` is enabled in `php.ini`)
```powershell
php database/init.php
php -S 127.0.0.1:8000 router.php
```

### Option 3: Windows PHP where `extension_dir` is not yet configured in `php.ini`
```powershell
php -d extension_dir="C:\Program Files\php-8.5.12\ext" -d extension=pdo_sqlite database/init.php
php -d extension_dir="C:\Program Files\php-8.5.12\ext" -d extension=pdo_sqlite -S 127.0.0.1:8000 router.php
```

Then open `http://127.0.0.1:8000` in your browser.
