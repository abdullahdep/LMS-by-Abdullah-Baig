# SAMS - Student Assignment Management System

A procedural PHP and MySQL/TiDB application with separate admin, teacher, and student workflows.

## Setup

1. Install PHP 8.1+ and enable the `mysqli` extension.
2. Import `database.sql` into your TiDB/MySQL server.
3. Configure `SAMS/.env` with `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD`, and `DB_DATABASE`.
4. Place the project in your web root so it is available at `http://localhost/SAMS/`.
5. Start the local PHP server:

   ```powershell
   php -S localhost:8000 -t C:\Users\Votfolio\Desktop\std
   ```

   Open `http://localhost:8000/SAMS/`.

   For an existing database, run this migration once before deploying the access controls:

   ```sql
   ALTER TABLE users
      ADD COLUMN account_active TINYINT(1) NOT NULL DEFAULT 1,
      ADD COLUMN can_submit_assignments TINYINT(1) NOT NULL DEFAULT 1,
      ADD COLUMN access_reason TEXT NULL;
   ```

## Demo Accounts

The seed data creates these accounts with password `password`:

- Admin: `admin@sams.test`
- Teacher: `teacher@sams.test`
- Student: `student@sams.test`

Change these credentials after installation.

## Uploads

Submitted files are limited to PDF, DOC, DOCX, and ZIP formats, with a 10 MB size limit.
Admins can manage student upload permissions and block student or teacher accounts from the Access Control page. A reason is required when blocking an account and is shown to that user at sign-in.


## installation
open mention below in cmd :

```
winget install PHP.PHP.8.5

php -S localhost:8000 -t . 

```
Open mention below in chrome:

```
http://localhost:8000/SAMS/

```