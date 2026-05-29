# STUCA

Student Course Assistance System built from the supplied ZIP specification.

## What is included

- PHP pages for authentication, dashboard, timetable, modules, study materials, assignments, results, past papers, and announcements.
- Reusable layout, sidebar, topbar, authentication, and data access code.
- MySQL schema and seed data in `database/schema.sql`.
- Demo fallback data so the UI can still load before MySQL is configured.
- Extracted UI reference screenshots in `docs/ui-designs`.

## Demo Accounts

All seeded accounts use the password `password`.

- Student: `student@stuca.local`
- Lecturer: `lecturer@stuca.local`
- Admin: `admin@stuca.local`

## Run Locally

Install PHP 8.1+ and MySQL, then from the project root run:

```powershell
php -S localhost:8000 -t public
```

Open `http://localhost:8000`.

## MySQL Setup

1. Create and seed the database:

```powershell
mysql -u root -p < database/schema.sql
```

2. Optional environment variables:

```powershell
$env:STUCA_DB_HOST="127.0.0.1"
$env:STUCA_DB_NAME="stuca"
$env:STUCA_DB_USER="root"
$env:STUCA_DB_PASS=""
```

If the database connection fails, STUCA automatically uses the built-in demo data so the interface remains usable.

## Folder Structure

```text
app/
  config/        Runtime and database configuration
  data/          Demo seed data for no-database preview
  includes/      Auth, helper, and layout functions
  models/        Database and demo repositories
database/        MySQL schema and seed records
docs/            Source UI reference assets extracted from the ZIP
public/          Web root
```
