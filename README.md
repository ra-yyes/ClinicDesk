## Project Information

- **Name:** Tareq ElRayyes
- **Instructor:** Mohammed Zoqlam
- **Repository Name:** ClinicDesk

# ClinicDesk

ClinicDesk is a PHP and MySQL clinic management dashboard for the Web Programming 2 final project.

The system is a private dashboard with one login page and three roles:

- **Admin**: manages users, doctors, specializations, appointments, and reports.
- **Doctor**: manages own schedule, appointment statuses, notes, profile, and prescriptions.
- **Patient**: books appointments, views appointment history, downloads prescriptions, and edits profile.

## Technologies

- PHP
- MySQL
- mysqli prepared statements
- XAMPP / WAMP
- AdminLTE 3 local assets
- HTML, CSS, Bootstrap/AdminLTE components

## Main Features

- Session-based authentication.
- Role-based access control.
- First-login password change support.
- CSRF protection for POST forms.
- Singleton database connection.
- OOP models extending `BaseModel`.
- Prepared statements for database queries.
- Admin user management with avatar uploads.
- Doctor management and doctor profile photo upload.
- Specialization CRUD.
- Patient appointment booking with conflict checks.
- Doctor appointment schedule and status updates.
- Admin appointment oversight with filters.
- Prescription creation with optional PDF upload.
- Secure prescription downloads through PHP controller.
- Role-based dashboard statistics.
- Admin reports with CSV export.


```text
clinicdesk/
├── index.php
├── .htaccess
├── README.md
├── config/
├── core/
├── models/
├── controllers/
├── views/
├── public/
│   ├── assets/adminlte/
│   └── uploads/
└── database/
    └── clinicdesk_db.sql
```

## Demo Accounts

After importing the SQL file, use these accounts:

| Role    | Email                | Password   |
| ------- | -------------------- | ---------- |
| Admin   | admin@clinic.local   | Admin@1234 |
| Doctor  | doctor@clinic.local  | Admin@1234 |
| Patient | patient@clinic.local | Admin@1234 |

If first-login enforcement is active for an account, the system will ask for a password change after login.

