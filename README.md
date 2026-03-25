# Harsh Lad — Portfolio (Laravel)

Personal portfolio site: Blade + Tailwind v4 + Vite, with database-backed content (profile, projects, experience, education, skills, contact messages).

## Requirements

- **PHP** 8.2+ with extensions Laravel needs (`pdo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `sqlite3` if using SQLite)
- **Composer** 2.x
- **Node.js** 20+ and **npm** (for Vite / Tailwind)

## Clone and install

```bash
git clone <your-repo-url> myPortfolio
cd myPortfolio
```

### 1. Environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 2. PHP dependencies

```bash
composer install
```

### 3. Database

Default in `.env.example` is **SQLite**. Create the file if it does not exist:

```bash
touch database/database.sqlite
```

Then run migrations and seed portfolio data:

```bash
php artisan migrate --seed
```

If you use **MySQL** (or another driver), set `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`, create the database, then run `php artisan migrate --seed`.

### 4. Front-end assets

```bash
npm install
npm run build
```

For local development with hot reload, use `npm run dev` (see “Run” below).

## Run the app

**Production-style (built assets):**

```bash
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

**Development (Vite + Laravel together):**

In one terminal:

```bash
php artisan serve
```

In another:

```bash
npm run dev
```

**Optional — one command** (server, queue listener, logs, Vite; requires `concurrently` from npm install):

```bash
composer run dev
```

## Optional: one-shot Composer setup

The project defines a `composer setup` script (install, `.env` if missing, key, migrate without seed, npm install, build). For a full portfolio DB with demo data, prefer the steps above and use `php artisan migrate --seed` instead of relying only on `composer setup` (which runs `migrate --force` without `--seed`).

## Configuration

- **Social links**: optional env vars in `.env` — see comments in `.env.example` (`SOCIAL_*`).
- **App URL**: set `APP_URL` in `.env` for correct asset URLs in production.

## License

Application code follows the project’s license. Laravel is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
