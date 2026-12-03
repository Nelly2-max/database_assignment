# Student Registration System

A small PHP 8+ / MySQL student registration application with HTML, CSS, JavaScript validation, server-side validation, PDO prepared statements, password hashing, CSRF protection, and duplicate-email handling.

## Folder structure

```text
student_registration_system/
├── assets/
│   ├── css/style.css
│   └── js/validation.js
├── config/database.php
├── database.sql
├── index.php
├── register.php
├── success.php
└── README.md
```

## Run with Laragon (Windows)

1. Start **Apache** and **MySQL** in Laragon.
2. Copy this whole folder into `C:\laragon\www\`.
3. Open `http://localhost/phpmyadmin`.
4. Select the **Import** tab, choose `database.sql`, and click **Import**. Alternatively, paste its SQL into the SQL tab and execute it.
5. Open `config/database.php`. The default Laragon settings are usually:
   - host: `localhost`
   - database: `student_registration`
   - username: `root`
   - password: empty
   Change these if your MySQL setup uses a different password.
6. Visit `http://localhost/student_registration_system/`.
7. Submit a test registration. Check phpMyAdmin → `student_registration` → `students` to confirm the record was saved.

## Important notes

- Use `index.php` through Apache; do not open it as a local file.
- JavaScript improves the user experience, but PHP validates all submitted values again.
- Passwords are stored as secure password hashes, never as plain text.
- SQL uses PDO prepared statements.
- Email addresses must be unique.
- The form includes a CSRF token.
- This is a learning starter, not a complete student information management system. Before public deployment, add HTTPS, email verification, login/password reset, privacy and retention policies, server-side rate limiting, and production database credentials stored outside the public web root.
