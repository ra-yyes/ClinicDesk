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