# CI/CD — Hostinger hPanel (lowkey.nextechzz.com)

Push to `main` branch → GitHub Actions automatically deploys to Hostinger.

---

## Flow

```
Git push (main) → GitHub Actions CI (tests) → Deploy workflow → SCP to Hostinger → migrate + cache
```

---

## Step 1: One-time Hostinger setup (hPanel)

### 1.1 Enable SSH

1. hPanel → **Advanced** → **SSH Access** → Enable
2. Note: **Host**, **Port** (usually `65002`), **Username**

### 1.2 Create MySQL database

1. hPanel → **Databases** → **MySQL Databases**
2. Create database + user + password

### 1.3 Upload project folder (first time only)

SSH into server:

```bash
cd ~/domains/lowkey.nextechzz.com
# OR cd ~/public_html (depends on your Hostinger plan layout)

git clone https://github.com/YOUR_USERNAME/aura-api.git .
# OR upload via File Manager
```

### 1.4 Point domain to Laravel `public` folder

**Option A (recommended):** hPanel → **Domains** → Document root → set to:

```
/home/USERNAME/domains/lowkey.nextechzz.com/public
```

**Option B:** Symlink:

```bash
# If Laravel is in aura-api subfolder:
ln -sfn ~/domains/lowkey.nextechzz.com/aura-api/public ~/domains/lowkey.nextechzz.com/public_html
```

### 1.5 Create production `.env` on server (ONLY ONCE)

```env
APP_NAME=Aura
APP_ENV=production
APP_KEY=base64:GENERATE_WITH_php_artisan_key:generate
APP_DEBUG=false
APP_URL=https://lowkey.nextechzz.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u123456789_aura
DB_USERNAME=u123456789_aurauser
DB_PASSWORD=your_mysql_password

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

SANCTUM_STATEFUL_DOMAINS=lowkey.nextechzz.com
SESSION_DOMAIN=.nextechzz.com
```

Run first-time setup:

```bash
bash deploy/setup-hostinger.sh
```

### 1.6 Cron job (streaks)

hPanel → **Cron Jobs**:

```
* * * * * cd /home/USERNAME/domains/lowkey.nextechzz.com && php artisan schedule:run >> /dev/null 2>&1
```

Replace path with your actual `HOSTINGER_DEPLOY_PATH`.

---

## Step 2: GitHub repository setup

### 2.1 Push code to GitHub

```bash
cd aura-api
git init
git add .
git commit -m "Initial Aura API"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/aura-api.git
git push -u origin main
```

### 2.2 Add GitHub Secrets

GitHub repo → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**

| Secret | Value | Example |
|--------|-------|---------|
| `HOSTINGER_HOST` | Server IP or hostname | `123.45.67.89` or `lowkey.nextechzz.com` |
| `HOSTINGER_USERNAME` | SSH username | `u123456789` |
| `HOSTINGER_SSH_KEY` | Private SSH key (full content) | `-----BEGIN OPENSSH PRIVATE KEY-----...` |
| `HOSTINGER_PORT` | SSH port | `65002` |
| `HOSTINGER_DEPLOY_PATH` | Absolute path to Laravel root on server | `/home/u123456789/domains/lowkey.nextechzz.com` |

### 2.3 Generate SSH key for GitHub Actions

On your local machine:

```bash
ssh-keygen -t ed25519 -C "github-actions-aura" -f aura_deploy_key -N ""
```

- Add **`aura_deploy_key.pub`** to Hostinger → SSH Access → **Authorized keys**
- Copy **`aura_deploy_key`** (private) content into GitHub secret `HOSTINGER_SSH_KEY`

### 2.4 (Optional) GitHub Environment

Repo → **Settings** → **Environments** → create `production` → add same secrets for extra protection.

---

## Step 3: Daily workflow (automatic)

Every time you push to `main`:

1. **CI** runs tests (`.github/workflows/ci.yml`)
2. **Deploy** uploads code + runs migrate + cache (`.github/workflows/deploy-hostinger.yml`)

Manual deploy: GitHub → **Actions** → **Deploy to Hostinger** → **Run workflow**

---

## Verify deployment

```bash
curl https://lowkey.nextechzz.com/api/v1/health
curl https://lowkey.nextechzz.com/api/v1/config/mood-options
```

Admin panel: https://lowkey.nextechzz.com/admin

---

## Troubleshooting

| Problem | Fix |
|---------|-----|
| 500 error after deploy | Check `storage/logs/laravel.log` on server |
| Permission denied | `chmod -R 775 storage bootstrap/cache` |
| `.env` overwritten | CI never uploads `.env` — restore from `.env.backup.*` |
| SSH connection failed | Verify port `65002`, firewall, authorized key |
| Composer not found | Use Hostinger SSH; run `which composer` or install locally |
| Document root wrong | Must point to Laravel `public/` folder |

---

## URLs for Flutter app

```dart
const baseUrl = 'https://lowkey.nextechzz.com/api/v1';
```
