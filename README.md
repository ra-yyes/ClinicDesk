## Project Information

- **Name:** Tareq ElRayyes
- **Instructor:** Mohammed Zoqlam - Yousef Sabbah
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



## Tech Stack

- PHP 8.2 (Apache), mysqli
- MySQL 8.0
- AdminLTE 3, Bootstrap, HTML/CSS
- Docker, Docker Compose, GitHub Actions (CI)

## Run with Docker

**Requirements:** Docker and Docker Compose v2.

```bash
git clone https://github.com/ra-yyes/ClinicDesk.git
cd ClinicDesk
cp .env.example .env
docker compose up --build -d
```

Wait about 20-30 seconds on the first run (MySQL imports `database/clinicdesk_db.sql` automatically), then open:

**http://localhost:8080**

Check status and logs:

```bash
docker compose ps
docker compose logs -f app
```

Shortcuts (if `make` is installed): `make run`, `make logs`, `make stop`, `make clean`.

## Demo Accounts

| Role    | Email                | Password   |
| ------- | -------------------- | ---------- |
| Admin   | admin@clinic.local   | Admin@1234 |
| Doctor  | doctor@clinic.local  | Admin@1234 |
| Patient | patient@clinic.local | Admin@1234 |

## How to Test

1. Open http://localhost:8080 and log in as the **patient**, then book an appointment.
2. Log out and log in as the **doctor**, then change the appointment status and add a prescription.
3. Log out and log in as the **admin**, then review appointments, users and reports.

## Stop and Clean Up

```bash
docker compose down 
docker compose down -v 
docker compose down -v --rmi local
```

To re-import the SQL file from scratch: `docker compose down -v` then `docker compose up --build -d`.

## Configuration

| Variable       | Default         | Description                |
| -------------- | --------------- | -------------------------- |
| `APP_PORT`     | `8080`          | Host port for the web app  |
| `DB_NAME`      | `clinicdesk_db` | Database name              |
| `DB_USER`      | `clinic`        | Database user              |
| `DB_PASS`      | `clinicpass`    | Database password          |
| `DB_ROOT_PASS` | `rootpass`      | MySQL root password        |

Set them in a `.env` file (see `.env.example`). If port 8080 is busy, set `APP_PORT=8081`.

## CI

GitHub Actions builds the Docker image and starts the full stack on every push and pull request to `main`.

## Attribution

- [AdminLTE 3](https://github.com/ColorlibHQ/AdminLTE) by Colorlib, MIT License.

## License

MIT, see [LICENSE](LICENSE).
