# Scoreline

Live scores, schedules, and standings for the 2026 NECVL D3 East volleyball league. Organizers enter set scores in the admin panel, and fans see updates within 15 seconds.

*The first version (`v0`, four static HTML/CSS pages) is still live at [samzea41.github.io/Scoreline/v0](https://samzea41.github.io/Scoreline/v0/).*

<img width="2276" height="1302" alt="Scoreline live scores dashboard" src="https://github.com/user-attachments/assets/ae878fee-dbda-4897-b827-5525338d54f0" />

<details>
<summary>More screenshots (Schedule &amp; match results)</summary>
<br />
<img width="2276" height="1302" alt="Scoreline schedule and match results view" src="https://github.com/user-attachments/assets/901ea943-0355-4c50-b5e8-9e3f18394d63" />


</details>

## How it works

Scoreline runs on **PHP 8.5 (Apache)**, **MySQL 8.4**, and **plain JavaScript** in two Docker containers.

```mermaid
flowchart TD
    Browser[Browser] -->|port 8080| Web[web: Apache + PHP]
    Cron[Cron] -->|src/hourly.php| Web
    Web -->|PDO, port 3306| DB[(db: MySQL)]
    DB --> Vol[(db_data volume)]
```

A few deliberate design choices in `v1.0`:

* **Web root isolation:** Only `public/` has a web address. Shared application code sits in `src/`, and SQL schemas plus 2026 season results live in `database/` outside the web root.
* **Calculated standings, not stored totals:** Storing win/loss counters separately makes it easy for standings to drift when an organizer fixes a typo in a past match. Scoreline treats set scores as the single source of truth and computes the table directly from them, so fixing a set score fixes the standings automatically.
* **Automated data sanity checks:** `src/hourly.php` flags results that cannot happen in real volleyball, such as a final set ending `25-24` or a match still marked live from an earlier day, and records every run in `job_runs`.

## Run it locally

Requires **Docker** with **Docker Compose**.

1. Clone the repository and create your local environment file:

```bash
git clone https://github.com/samzea41/Scoreline.git
cd Scoreline
cp .env.example .env
```

2. Open `.env` and set your two passwords.

3. Build and start the containers:

   ```bash
   docker compose up -d --build
   ```

4. Wait a few seconds for MySQL to finish initializing on the first run, then create an admin account:

   ```bash
   docker compose exec web php src/create-admin.php
   ```

* **Site:** http://localhost:8080
* **Admin:** http://localhost:8080/admin/login.php

> **Resetting the database:** MySQL only loads the SQL files in `database/` on the first start. After changing anything in `database/` or updating passwords in `.env`, run `docker compose down -v` and start again. This deletes all local data.

### Running the hourly check

Run it once manually:

```bash
docker compose exec web php src/hourly.php
```

Or schedule it on the host with `cron`:

```cron
0 * * * * cd /path/to/Scoreline && /usr/bin/docker compose exec -T web php src/hourly.php
```

## Roadmap

* **v0:** Four static pages in HTML and CSS
* **v1.0 (now):** PHP and MySQL backend with an admin panel, live polling, and hourly checks
* **v1.1 (next):** Automated tests, HTTPS deployment, backups, and uptime monitoring
* **v2.0 (planned):** Multiple leagues, role-based access, and security tests

---

*Unofficial student project; not affiliated with NECVL.*
