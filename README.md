# DropH

Senior-friendly hospital appointment system (Laravel 13 + Vue 3 + Sanctum + Tailwind). The **Vue SPA lives in `frontend/`** as its own Vite app; Laravel serves the REST API and a small gateway page at `/`. See `system_prompt.txt` for the full product brief.

## Requirements

- PHP 8.3+, Composer, Node.js 20+
- **Database:** SQLite (default in `.env.example`) for a quick start, or **MySQL** with **phpMyAdmin** as described in the product brief (`system_prompt.txt`) via Docker below.

## MySQL and phpMyAdmin (Docker)

Matches the brief (MySQL + phpMyAdmin for schema management). Requires [Docker Desktop](https://www.docker.com/products/docker-desktop/) (or Docker Engine + Compose).

1. Start containers:

   ```bash
   docker compose up -d
   ```

2. Copy `.env.example` to `.env` (if needed), set at least:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=droph
   DB_USERNAME=droph
   DB_PASSWORD=droph
   ```

   Defaults match `docker-compose.yml` (`MYSQL_DATABASE`, `MYSQL_USER`, `MYSQL_PASSWORD`, `MYSQL_ROOT_PASSWORD`). Override any of these with same-named env vars when running `docker compose up` if you prefer different credentials.

3. Run migrations:

   ```bash
   php artisan migrate --seed
   ```

4. **phpMyAdmin:** open [http://127.0.0.1:8080](http://127.0.0.1:8080). Sign in with user `droph` / password `droph`, or `root` / `root` (defaults).

To use another host port for MySQL or phpMyAdmin, set `MYSQL_PUBLISH_PORT` or `PHPMYADMIN_PUBLISH_PORT` before `docker compose up`.

## First-time setup

```bash
composer install
copy .env.example .env   # Windows; use cp on Unix
php artisan key:generate
php artisan migrate --seed
npm install
npm install --prefix frontend
copy frontend\.env.example frontend\.env   # optional; sets VITE_API_TARGET for the dev proxy
npm run build
npm run build --prefix frontend
```

Root `npm run build` compiles **Blade-only** Tailwind (e.g. `welcome`) into `public/build/`. The UI uses **`frontend/dist`** after `npm run build --prefix frontend`.

`npm run build` runs a `prebuild` step that deletes `public/hot` so Laravel does not point at a stale Vite dev server.

## Run locally

**Port 8000:** Many Python tools default to **8000**. If Laravel is not listening there, use another port for `php artisan serve` (this project defaults to **8890** in `composer run dev`).

1. **API (Laravel):** `php artisan serve --host=127.0.0.1 --port=8890`
2. **UI (Vue):** `npm run dev --prefix frontend` (or `cd frontend` then `npm run dev`)

Open the app at **`http://127.0.0.1:5173`**. The Vite dev server **proxies** `/api` and `/sanctum` to `VITE_API_TARGET` (default `http://127.0.0.1:8890` — see `frontend/.env.example`).

Visiting **`http://127.0.0.1:8890/`** shows a short gateway page with a link to the Vue URL (`FRONTEND_URL` in `.env`, default `http://127.0.0.1:5173`).

**One command**

```bash
composer run dev
```

Starts PHP on **8890**, the queue worker, and **`npm run dev` in `frontend/`**. Open **http://127.0.0.1:5173** for the UI.

## Demo accounts (after `migrate --seed`)

| Role    | Email               | Password   |
|---------|---------------------|------------|
| Admin   | admin@droph.test    | `password` |
| Staff   | staff@droph.test    | `password` |
| Doctor  | doctor@droph.test   | `password` |
| Patient | patient@droph.test  | `password` |
| Patient | patient2@droph.test | `password` |

## Quick health check

```bash
composer run verify
```

Runs **`php artisan test`**, root **`npm run build`**, and **`npm run build --prefix frontend`**.

## Course testing documents (Group 2)

Pre-final **Doc 1, 2, 5, 6, 7, 8, 9** JSON sources and generators live under **`docs/`** (see `docs/instructions.txt`). After `pip install python-docx openpyxl`, run `python docs/testing/document-data/generate_documents.py` to emit `Group2_DropH_Doc*.docx` / `.xlsx` under `docs/testing/documents/`.

## Tests and production builds

```bash
php artisan test
npm run build
npm run build --prefix frontend
```

## API

REST base path: **`/api/v1`**. Authenticated routes expect header `Authorization: Bearer <token>` (Sanctum personal access token).

## License

MIT (Laravel components remain under their respective licenses.)
