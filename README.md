# Scoreline

<img width="3378" height="1891" alt="image" src="https://github.com/user-attachments/assets/5d3f2987-f8ef-4664-bdcf-946e3a8d8f07" />
<img width="3378" height="1891" alt="image" src="https://github.com/user-attachments/assets/b8be71e6-6eea-4074-b5d1-5334294f1a5b" />


Live scores, schedule and standings for a volleyball league (2026 NECVL D3 East).
The organizer enters set scores in the admin, and fans see them within 15 seconds.
Unofficial student project.

The first version, four static pages, is still online:
https://samzea41.github.io/Scoreline/v0/

## Run it

You need Docker with Docker Compose.

```bash
git clone https://github.com/samzea41/Scoreline.git
cd Scoreline
cp .env.example .env    # set your own two passwords in .env
docker compose up -d --build
docker compose exec web php src/create-admin.php
```

- Site: http://localhost:8080
- Admin: http://localhost:8080/admin/login.php

The database files only load on the first start. After a change in `database/`
or a new password in `.env`, run `docker compose down -v` and start again.
This deletes all data.

## Hourly check

`src/hourly.php` looks for results that can't be right, such as a final set of
25-24 or a match still live from an earlier day. Each run is saved in `job_runs`.

```bash
docker compose exec web php src/hourly.php
```

With cron:

```
0 * * * * cd /path/to/Scoreline && /usr/bin/docker compose exec -T web php src/hourly.php
```

## How it works

PHP 8.5 on Apache, MySQL 8.4 and plain JavaScript, in two containers.

```mermaid
flowchart LR
  Browser -->|port 8080| Web[web: Apache + PHP]
  Web -->|PDO, port 3306| DB[(db: MySQL)]
  DB --> Volume[(db_data volume)]
  Cron -->|src/hourly.php| Web
```

Only `public/` has a web address. The shared code is in `src/`, and the tables
and 2026 results are in `database/`. Standings are not stored. They are
calculated from the set scores, so a corrected score also corrects the table.

## Versions

- **v0:** four static pages in HTML and CSS
- **v1.0 (now):** PHP and MySQL, with an admin and live scores
- **v1.1 (next):** tests, HTTPS, backups and monitoring
- **v2.0 (planned):** several leagues, roles and security tests
