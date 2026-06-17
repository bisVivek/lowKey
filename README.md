# Aura API

Laravel 12 backend for the Aura mood-sharing social app. Includes Sanctum API authentication, Filament v5 admin panel, streak tracking, aura scoring, badges, compliments, and notifications.

## Requirements

- PHP 8.2+
- Composer
- MySQL 8+ (recommended for Hostinger)
- Node.js (optional, for asset builds)

## CI/CD (Hostinger auto-deploy)

Push to `main` → GitHub Actions deploys to **https://lowkey.nextechzz.com**

Full setup guide: **[deploy/DEPLOYMENT.md](deploy/DEPLOYMENT.md)**

Required GitHub Secrets: `HOSTINGER_HOST`, `HOSTINGER_USERNAME`, `HOSTINGER_SSH_KEY`, `HOSTINGER_PORT`, `HOSTINGER_DEPLOY_PATH`

---

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

API base URL: `http://localhost:8000/api/v1`

Admin panel: `http://localhost:8000/admin`

Default admin credentials (after seeding):

- Email: `admin@aura.app`
- Password: `password`

## Hostinger hPanel Deployment

### 1. Upload files

1. Log in to **hPanel** → **Websites** → select your domain.
2. Open **File Manager** (or connect via FTP/SFTP).
3. Upload the project to a folder such as `aura-api` (outside `public_html` if possible).
4. Point your domain/subdomain document root to `aura-api/public`.

### 2. Create MySQL database

1. hPanel → **Databases** → **MySQL Databases**.
2. Create a database, user, and password.
3. Grant the user full privileges on the database.

### 3. Configure environment

Create or edit `.env` in the project root:

```env
APP_NAME=Aura
APP_ENV=production
APP_KEY=base64:...   # run php artisan key:generate
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_user
DB_PASSWORD=your_password

SANCTUM_STATEFUL_DOMAINS=your-domain.com
SESSION_DOMAIN=.your-domain.com
```

### 4. Install dependencies & migrate

Via hPanel **SSH** (or **Advanced** → **SSH Access**):

```bash
cd ~/domains/your-domain.com/aura-api
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 5. Set permissions

```bash
chmod -R 775 storage bootstrap/cache
```

Ensure the web server user can write to `storage` and `bootstrap/cache`.

### 6. Cron job (streak calculation)

hPanel → **Advanced** → **Cron Jobs** → add:

```
* * * * * cd /home/USER/domains/your-domain.com/aura-api && php artisan schedule:run >> /dev/null 2>&1
```

This runs the daily `aura:calculate-streaks` command at 00:05 server time.

### 7. SSL

Enable **SSL** in hPanel for your domain (free Let's Encrypt).

## API Overview

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/api/v1/auth/register` | No | Register |
| POST | `/api/v1/auth/login` | No | Login |
| POST | `/api/v1/auth/logout` | Yes | Logout |
| GET | `/api/v1/auth/me` | Yes | Current user |
| GET | `/api/v1/users/{username}` | No | Public profile |
| PUT | `/api/v1/users/me` | Yes | Update profile |
| GET | `/api/v1/users/me/stats` | Yes | User stats |
| GET | `/api/v1/users/search?q=` | Yes | Search users |
| POST | `/api/v1/users/me/avatar` | Yes | Upload avatar |
| POST | `/api/v1/moods` | Yes | Post mood (one/day) |
| GET | `/api/v1/moods/today` | Yes | Today's mood |
| GET | `/api/v1/moods/feed` | Yes | Following feed |
| POST | `/api/v1/compliments` | Yes | Send compliment |
| GET | `/api/v1/explore/leaderboard` | No | Top users |
| GET | `/api/v1/health` | No | Health check |

Send the Sanctum token in the `Authorization: Bearer {token}` header.

## Admin Panel

Filament admin is at `/admin`. Only users with `is_admin = true` can access the panel.

## License

MIT
