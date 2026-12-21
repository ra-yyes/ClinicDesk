# Technical Notes

## Biggest Docker problem and how I solved it

 The project worked on my computer with XAMPP but it was not ready for Docker The most serious issue was that the database settings file `config/database.php` was listed in `.gitignore` so it was never uploaded to GitHub. Anyone who cloned the repository would get a "file not found" error when starting the app.

I also had a few smaller problems:

- `BASE_URL` was fixed to `http://localhost/clinicdesk/` and `.htaccess` had `RewriteBase /clinicdesk/`. In Docker the app runs at `http://localhost:8080/`, so links and routing would break.
- I first tried `const BASE_URL = getenv(...)`, but PHP does not allow function calls inside `const`.
- The app could start before MySQL finished importing the database.
- The first `docker compose build` failed with "failed to connect to the docker API" because Docker Desktop was not running.

**Solution:**

- I created a `config/database.php` file with no secrets. It reads the values from environment variables and uses the old XAMPP values if they are missing. I removed it from `.gitignore`.
- I changed `BASE_URL` to use `define()` with `getenv()`, and Docker Compose sets it to `http://localhost:8080/`.
- I removed `RewriteBase` from `.htaccess` and enabled `mod_rewrite` in the Dockerfile.
- I added a MySQL healthcheck and `depends_on: condition: service_healthy`, so the app waits for the database. The SQL file is imported automatically on the first start.
- I started Docker Desktop before building.

## Deploying to a VPS (Assignment 3)

**Provider:** AWS EC2 (Ubuntu 24.04, t3.micro, Stockholm region). Public URL: http://13.51.160.90:8080

**Challenges and how I solved them**

- **The recommended provider did not work.** The Claw Cloud site returned "503 Service Unavailable" in every browser I tried, and the Play with Docker service has been shut down. I switched to AWS EC2, which has a free-tier eligible instance type.
- **Docker was not installed.** The Ubuntu image already had Git but not Docker. I installed Docker Engine and the Compose plugin from Docker's official apt repository, added the user to the docker group, and had to reconnect to the terminal so the group change took effect.
- **The site was not reachable from outside.** The EC2 firewall (security group) only allows SSH by default, so I added an inbound rule for TCP port 8080 before launching the instance.
- **BASE_URL pointed to localhost.** docker-compose.yml fixed the app address to localhost:8080, so links and redirects would break on the server. I made BASE_URL configurable through the .env file (pull request #2) and set it to the server IP on the VPS.
- **A small file mistake.** When I added BASE_URL to .env.example, the new line was glued to the previous line because the file had no final newline. I noticed it in git diff and fixed it before committing.

**Lesson:** a deployment should be configurable through environment variables, not hard-coded values, and `git diff` before every commit catches mistakes early. Also, the public IP of an EC2 instance changes if it is stopped and started, so BASE_URL must be updated (or an Elastic IP used).
