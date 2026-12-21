## Project Information

- **Name:** Tareq ElRayyes
- **Instructor:** Mohammed Zoqlam - Yousef Sabbah
- **Repository Name:** ClinicDesk

# ClinicDesk

ClinicDesk is a PHP and MySQL clinic management dashboard for the Web Programming 2 final project. It runs in Docker and is deployed to a VPS (AWS EC2).

The system is a private dashboard with one login page and three roles:

- **Admin**: manages users, doctors, specializations, appointments, and reports.
- **Doctor**: manages own schedule, appointment statuses, notes, profile, and prescriptions.
- **Patient**: books appointments, views appointment history, downloads prescriptions, and edits profile.

## Production URL

The project is deployed on an AWS EC2 instance (Ubuntu 24.04, Europe/Stockholm region):

**http://13.51.160.90:8080**

Demo login: `admin@clinic.local` / `Admin@1234`

> Note: this is a student demo server and it will be terminated after grading, so the URL may stop responding.

## Tech Stack

- PHP 8.2 (Apache), mysqli prepared statements
- MySQL 8.0
- AdminLTE 3 local assets, Bootstrap, HTML/CSS
- Docker, Docker Compose, GitHub Actions (CI)
- Deployment: AWS EC2 (Ubuntu 24.04 LTS)

The project can also run without Docker on XAMPP / WAMP by importing `database/clinicdesk_db.sql`.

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

## Project Structure

```text
ClinicDesk/
├── index.php
├── .htaccess
├── Dockerfile
├── docker-compose.yml
├── .env.example
├── Makefile
├── README.md
├── LICENSE
├── config/
├── core/
├── models/
├── controllers/
├── views/
├── public/
│   ├── assets/adminlte/
│   └── uploads/
├── database/
│   └── clinicdesk_db.sql
├── docs/
│   ├── notes.md
│   └── screenshots/
└── .github/workflows/
```

## Run with Docker (local)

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

## Deploying to a VPS (AWS EC2)

These are the steps used for the production deployment above.

1. **Create the server:** launch an EC2 instance (Ubuntu Server 24.04 LTS, `t3.micro`, 20 GiB gp3). In the security group allow inbound TCP **22** (SSH) and **8080** (the app).
2. **Connect:** use EC2 Instance Connect (browser terminal) with the user `ubuntu`.
3. **Check Git and install Docker** (Git is already installed on Ubuntu):
   ```bash
   sudo apt-get update
   sudo apt-get install -y ca-certificates curl
   sudo install -m 0755 -d /etc/apt/keyrings
   sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
   sudo chmod a+r /etc/apt/keyrings/docker.asc
   echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
   sudo apt-get update
   sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
   sudo usermod -aG docker ubuntu
   ```
   Reconnect to the terminal, then verify: `git --version`, `docker --version`, `docker compose version`.
4. **Clone the repository:**
   ```bash
   git clone https://github.com/ra-yyes/ClinicDesk.git
   cd ClinicDesk
   ```
5. **Set the public address** (replace `<SERVER_IP>` with the server's public IP):
   ```bash
   cp .env.example .env
   sed -i 's|^BASE_URL=.*|BASE_URL=http://<SERVER_IP>:8080/|' .env
   ```
6. **Build and run:**
   ```bash
   docker compose build
   docker compose up -d
   docker compose ps
   ```
7. **Verify:** open `http://<SERVER_IP>:8080` in a browser.

To update the deployment later: `git pull && docker compose up -d --build`.

## Demo Accounts

After the database is imported, use these accounts:

| Role    | Email                | Password   |
| ------- | -------------------- | ---------- |
| Admin   | admin@clinic.local   | Admin@1234 |
| Doctor  | doctor@clinic.local  | Admin@1234 |
| Patient | patient@clinic.local | Admin@1234 |

If first-login enforcement is active for an account, the system will ask for a password change after login.

## How to Test

1. Open the app (`http://localhost:8080` locally, or the Production URL) and log in as the **patient**, then book an appointment.
2. Log out and log in as the **doctor**, then change the appointment status and add a prescription.
3. Log out and log in as the **admin**, then review appointments, users and reports.

## Stop and Clean Up

```bash
docker compose down                  # stop and remove containers (data is kept)
docker compose down -v               # also delete database and uploads volumes
docker compose down -v --rmi local   # also remove the built image
```

To re-import the SQL file from scratch: `docker compose down -v` then `docker compose up --build -d`.

## Configuration

| Variable       | Default                 | Description                                           |
| -------------- | ----------------------- | ----------------------------------------------------- |
| `APP_PORT`     | `8080`                  | Host port for the web app                             |
| `BASE_URL`     | `http://localhost:8080/`| Public address of the app (set to the server IP on a VPS) |
| `DB_NAME`      | `clinicdesk_db`         | Database name                                         |
| `DB_USER`      | `clinic`                | Database user                                         |
| `DB_PASS`      | `clinicpass`            | Database password                                     |
| `DB_ROOT_PASS` | `rootpass`              | MySQL root password                                   |

Set them in a `.env` file (see `.env.example`). If port 8080 is busy, set `APP_PORT=8081` and update `BASE_URL` to match.

## CI

GitHub Actions builds the Docker image and starts the full stack on every push and pull request to `main`.

## Attribution

- [AdminLTE 3](https://github.com/ColorlibHQ/AdminLTE) by Colorlib, MIT License.

## License

MIT, see [LICENSE](LICENSE).
