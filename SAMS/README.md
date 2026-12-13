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

## Demo Accounts

The seed data creates these accounts with password `password`:

- Admin: `admin@sams.test`
- Teacher: `teacher@sams.test`
- Student: `student@sams.test`

Change these credentials after installation.

## Uploads

Submitted files are limited to PDF, DOC, DOCX, and ZIP formats, with a 10 MB size limit.
