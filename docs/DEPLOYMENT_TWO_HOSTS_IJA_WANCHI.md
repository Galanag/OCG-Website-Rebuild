# OCG Website — Two-Host Deployment Guide (Ija Developers + Wanchi Dandi)

## Architecture Overview

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                         OCG Website Architecture                            │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                             │
│   HOSTING A — IJA DEVELOPERS (Public Website)                              │
│   ┌─────────────────────────────────────────────────────────────────────┐  │
│   │  https://ocg-staging.ijadevelopers.com                              │  │
│   │  /home/ijadeveloperscom/ocg-staging.ijadevelopers.com              │  │
│   │  • PHP public website                                               │  │
│   │  • PHP admin interface                                              │  │
│   │  • Static assets (CSS, JS, images)                                  │  │
│   │  • PHP forms and frontend routes                                    │  │
│   │  • API calls via includes/api.php → https://ocg.wanchi-dandi.com   │  │
│   └─────────────────────────────────────────────────────────────────────┘  │
│                                    │                                        │
│                                    │ HTTPS + CORS + Cookies                │
│                                    ▼                                        │
│   HOSTING B — WANCHI DANDI (API Backend)                                 │
│   ┌─────────────────────────────────────────────────────────────────────┐  │
│   │  https://ocg.wanchi-dandi.com                                        │  │
│   │  /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild       │  │
│   │  • Node.js 22 Express API (backend/)                               │  │
│   │  • Prisma 7 + MySQL (MariaDB adapter)                              │  │
│   │  • MySQL database (cPanel)                                         │  │
│   │  • Local media storage                                             │  │
│   │  • Argon2id password hashing (@node-rs/argon2)                    │  │
│   └─────────────────────────────────────────────────────────────────────┘  │
│                                                                             │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## 1. GitHub Workflow

### Branch Strategy
- **Main branch**: `feat/supabase-postgres-vercel` (renamed to `feat/mysql-wanchi-deploy` after merge)
- Both hosting accounts pull from the same GitHub repository
- Use deploy keys or GitHub personal access tokens for read-only access

### Local Development (Ubuntu)
```bash
# 1. Pull latest changes
cd /home/gal/Desktop/Projects/OCG-Website-Rebuild
git pull origin feat/supabase-postgres-vercel

# 2. Run tests locally
npm run build           # Frontend build
cd backend && npm run build && npm run test

# 3. Commit and push
git add -A
git commit -m "feat: description of changes"
git push origin feat/supabase-postgres-vercel
```

### Ija Developer Deployment (Frontend Only)
```bash
# On Ija server
cd /home/ijadeveloperscom/repositories/ocg-website-rebuild
git pull origin feat/supabase-postgres-vercel

# Deploy frontend only to document root
rsync -av --delete \
  --exclude='backend/' \
  --exclude='admin/src/' \
  --exclude='backend/' \
  --exclude='node_modules/' \
  --exclude='.git/' \
  --exclude='.env*' \
  --exclude='tests/' \
  --exclude='*.log' \
  --exclude='storage/' \
  --exclude='uploads/' \
  /home/ijadeveloperscom/repositories/ocg-website-rebuild/ \
  /home/ijadeveloperscom/ocg-staging.ijadevelopers.com/

# Update API URL in Ija environment
echo "OCG_API_URL=https://ocg.wanchi-dandi.com/api/v1" >> /home/ijadeveloperscom/ocg-staging.ijadevelopers.com/.env

# Preserve uploads and storage
# Do NOT overwrite storage/ or uploads/ directories
```

### Wanchi Dandi Deployment (API Backend)
```bash
# On Wanchi server
cd /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild
git pull origin feat/supabase-postgres-vercel

# Backend deployment
cd backend
npm ci --prefer-offline --no-audit --no-fund
npm run build

# Database migrations
npx prisma migrate deploy
npx prisma generate

# Create admin user (first time only)
npm run bootstrap:admin:secure
# Enter password: 22441Ggaa1!
# Confirm password: 22441Ggaa1!

# Restart Node.js application in cPanel
# Use cPanel "Node.js Selector" → Restart
```

---

## 2. Cross-Domain Authentication Configuration

### Architecture
- **Frontend (Ija)**: `https://ocg-staging.ijadevelopers.com` (PHP)
- **API (Wanchi)**: `https://ocg.wanchi-dandi.com` (Node.js)
- **Different registrable domains**: `ijadevelopers.com` vs `wanchi-dandi.com`

### Authentication Mechanism
- **Session cookies**: `ocg_session` (HttpOnly, Secure, SameSite=None)
- **CSRF tokens**: `ocg_csrf` (HttpOnly=false, Secure, SameSite=None)
- **Bearer token**: Also returned in JSON response for SPA compatibility

### Cookie Configuration (backend/src/controllers/auth.controller.ts)
```typescript
const cookieOptions = {
  httpOnly: true,
  secure: true,           // Required for SameSite: None
  sameSite: "none",       // Cross-site cookies
  path: "/",
  maxAge: 8 * 60 * 60 * 1000,  // 8 hours
};
```
- `SameSite: None` + `Secure: true` required for cross-site cookies
- CSRF cookie: `httpOnly: false` (JavaScript needs to read it)
- Both cookies require HTTPS (production)

### CORS Configuration (backend/src/app.ts)
```typescript
app.use(cors({
  origin(origin, callback) {
    const allowedOrigins = [
      ...env.corsOrigins,
      env.PUBLIC_APP_URL,           // https://ocg-staging.ijadevelopers.com
      env.API_PUBLIC_URL,           // https://ocg.wanchi-dandi.com
      'https://ocg-staging.ijadevelopers.com',
      'https://www.ocg-staging.ijadevelopers.com',
    ];
    if (!origin || allowedOrigins.includes(origin)) {
      callback(null, true);
      return;
    }
    callback(new ApiError(403, "Origin not allowed"));
  },
  credentials: true,  // Allow cookies
  methods: ["GET", "POST", "PUT", "PATCH", "DELETE", "OPTIONS"],
  allowedHeaders: ["Content-Type", "X-CSRF-Token"],
}));
```

### CSRF Protection
- Double-submit cookie pattern
- CSRF token in `ocg_csrf` cookie + `X-CSRF-Token` header
- Required for all mutating requests (POST, PUT, PATCH, DELETE)

### Cross-Domain Cookie Flow
```
1. Browser (ocg-staging.ijadevelopers.com) → POST https://ocg.wanchi-dandi.com/api/v1/auth/login
2. API sets cookies:
   - Set-Cookie: ocg_session=...; Secure; SameSite=None; HttpOnly; Path=/; Domain=.wanchi-dandi.com
   - Set-Cookie: ocg_csrf=...; Secure; SameSite=None; Path=/; Domain=.wanchi-dandi.com
3. Browser stores cookies for .wanchi-dandi.com
3. Subsequent requests to ocg.wanchi-dandi.com include cookies automatically
4. CSRF token read from cookie, sent in X-CSRF-Token header
```

---

## 3. Frontend Deployment to Ija Developers

### Deployment Script
```bash
#!/bin/bash
# deploy-frontend-ija.sh

set -e

REPO_DIR="/home/ijadeveloperscom/repositories/ocg-website-rebuild"
DEST_DIR="/home/ijadeveloperscom/ocg-staging.ijadevelopers.com"
BACKUP_DIR="/home/ijadeveloperscom/backups/$(date +%Y%m%d_%H%M%S)"

echo "=== OCG Frontend Deployment to Ija Developers ==="

# 1. Backup current deployment
mkdir -p "$BACKUP_DIR"
rsync -av --exclude='storage' --exclude='uploads' "$DEST_DIR/" "$BACKUP_DIR/"

# 2. Pull latest code
cd /home/ijadeveloperscom/repositories/ocg-website-rebuild
git fetch origin
git checkout feat/supabase-postgres-vercel
git pull origin feat/supabase-postgres-vercel

# 3. Build frontend assets
npm ci --prefer-offline
npm run build

# 4. Deploy to document root (preserve storage/uploads)
rsync -av --delete \
  --exclude='backend/' \
  --exclude='admin/src/' \
  --exclude='backend/' \
  --exclude='node_modules/' \
  --exclude='.git/' \
  --exclude='.env*' \
  --exclude='tests/' \
  --exclude='*.log' \
  --exclude='storage/' \
  --exclude='uploads/' \
  --exclude='.git/' \
  --exclude='*.md' \
  --exclude='docs/' \
  --exclude='tests/' \
  . "$DEST_DIR/"

# 5. Set environment variable for API URL
echo "OCG_API_URL=https://ocg.wanchi-dandi.com/api/v1" > "$DEST_DIR/.env"

# 6. Verify deployment
echo "Verifying deployment..."
curl -s -o /dev/null -w "%{http_code}" https://ocg-staging.ijadevelopers.com/ | grep -q "200" && echo "✓ Homepage OK" || echo "✗ Homepage failed"

echo "=== Deployment complete ==="
```

### Files to Deploy (Include)
```
├── *.php (all PHP pages)
├── includes/ (all PHP includes)
├── assets/ (CSS, JS, images)
├── admin/ (admin interface)
├── assets/img/ (images)
├── storage/ (preserve - do not overwrite)
├── uploads/ (preserve - do not overwrite)
├── .htaccess
├── robots.txt
├── sitemap.xml
└── .env (API URL only)
```

### Files to Exclude
```
backend/           # Backend source code
admin/src/         # Admin TypeScript source
node_modules/      # Dependencies
.git/              # Git metadata
.env*              # Environment files (except .env with API URL)
tests/             # Test files
*.log              # Log files
docs/              # Documentation
tests/             # Test files
*.md               # Markdown files (except README)
```

---

## 4. Wanchi Dandi API Deployment

### cPanel Node.js Selector Setup
1. **Log into Wanchi Dandi cPanel**
2. Go to **Setup Node.js App** → **Create Application**
3. Configuration:
   - **Node.js version**: 22 (or latest 22.x available)
   - **Application mode**: Production
   - **Application root**: `/home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild/backend`
   - **Application URL**: `ocg.wanchi-dandi.com` (or subdomain)
   - **Application startup file**: `dist/server.js`
   - **Passenger log file**: `/home/<USER>/logs/passenger.log`
2. **Environment Variables** (add in cPanel Node.js Selector):
   ```
   NODE_ENV=production
   PORT=3100
   LOG_LEVEL=info
   PUBLIC_APP_URL=https://ocg-staging.ijadevelopers.com
   API_PUBLIC_URL=https://ocg.wanchi-dandi.com/api/v1
   CORS_ORIGINS=https://ocg-staging.ijadevelopers.com,https://www.ocg-staging.ijadevelopers.com
   COOKIE_SECURE=true
   LOG_LEVEL=info
   DATABASE_URL=mysql://cpaneluser_dbuser:password@localhost:3306/cpaneluser_dbname
   DATABASE_CONNECTION_LIMIT=5
   ADMIN_NAME="OCG Administrator"
   ADMIN_EMAIL=admin@ocg.et
   ADMIN_PASSWORD=your_secure_password_min_12_chars
   SMTP_HOST=mail.wanchi-dandi.com
   SMTP_PORT=465
   SMTP_SECURE=true
   SMTP_USER=noreply@wanchi-dandi.com
   SMTP_PASSWORD=your_smtp_password
   SMTP_FROM="OCG Website <noreply@wanchi-dandi.com>"
   EXPOSE_PASSWORD_RESET=false
   UPLOAD_MAX_BYTES=10485760
   STORAGE_LOCAL_ROOT=/home/WANCHI_CPANEL_USER/repositories/ocg-website-rebuild/backend/storage
   SESSION_TTL_HOURS=8
   PASSWORD_RESET_TTL_MINUTES=30
   ```
3. **Save and Restart** the application

### Build Process on Wanchi
```bash
cd /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild

# Backend
cd backend
npm ci --prefer-offline --no-audit --no-fund
npm run build

# Generate Prisma client
npx prisma generate

# Run migrations
npx prisma migrate deploy

# Verify database connection
npx prisma db pull --print  # Verify schema matches

# Create admin user (first time only)
npm run bootstrap:admin:secure
```

### Storage Directory Setup
```bash
# Create storage directory with proper permissions
mkdir -p /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild/backend/storage/uploads
mkdir -p /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild/backend/storage/partner-uploads
chmod 755 /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild/backend/storage
chmod 755 /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild/backend/storage/uploads
chmod 755 /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild/backend/storage/partner-uploads
```

---

## 5. Database Setup (Wanchi Dandi cPanel)

### Create MySQL Database in cPanel
1. Log into **Wanchi Dandi cPanel**
2. Go to **MySQL Databases**
3. **Create Database**: `ocg_cms` (will be prefixed: `cpaneluser_ocg_cms`)
4. **Create User**: `ocg_admin` (prefixed: `cpaneluser_ocg_admin`)
5. **Password**: Generate strong password (URL-encode special chars)
5. **Assign User to Database**: Select user + database → **All Privileges**
6. **Note credentials**:
   - Database: `cpaneluser_ocg_cms`
   - User: `cpaneluser_ocg_admin`
   - Password: (URL-encoded)
   - Host: `localhost` (or cPanel MySQL host)
   - Port: `3306`

### DATABASE_URL Format
```bash
# Format: mysql://USERNAME:PASSWORD@HOST:3306/DATABASE
# Special chars in password MUST be URL-encoded:
# $ → %24, @ → %40, # → %23, ! → %21, * → %2A, ( → %28, ) → %29

# Example:
DATABASE_URL="mysql://cpaneluser_ocg_admin:Pass%24word%21@localhost:3306/cpaneluser_ocg_cms"
```

### Prisma Migration Deployment
```bash
cd /home/<WANCHI_CPANEL_USER>/repositories/ocg-website-rebuild/backend

# Deploy migrations (creates tables if not exist)
npx prisma migrate deploy

# Generate Prisma client
npx prisma generate

# Verify migration status
npx prisma migrate status
# Expected: "Database schema is up to date!"

# Verify database connection
npx prisma db pull --print
```

### Verify Database Tables
```sql
-- Run in cPanel phpMyAdmin or MySQL CLI
USE cpaneluser_ocg_cms;
SHOW TABLES;
-- Expected tables: User, Role, UserRole, Session, PasswordResetToken,
-- Project, ProjectAttachment, ProjectImage, ProjectStatusHistory,
-- Announcement, AnnouncementAttachment, NewsArticle, NewsImage,
-- Event, MediaAsset, ContactSubmission, SurveySubmission,
-- PartnershipSubmission, AuditLog, PageSection, SiteSetting
```

---

## 7. GitHub and Deployment Workflow

### GitHub Repository Setup
1. **Repository**: `Galanag/OCG-Website-Rebuild`
2. **Branch**: `feat/supabase-postgres-vercel` (rename to `feat/mysql-wanchi-deploy` after migration)
3. **Deploy Keys** (read-only access for each server):
   - Ija Developer: Deploy key with read access
   - Wanchi Dandi: Deploy key with read access

### GitHub Actions (Optional CI/CD)
```yaml
# .github/workflows/deploy.yml
name: Deploy

on:
  push:
    branches: [feat/supabase-postgres-vercel]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
      - uses: actions/setup-node@v4
        with: { node-version: '22' }
      - run: cd backend && npm ci && npm run build && npm run test
      - run: npm run build && npm run build:admin && npm run test:php

  deploy-frontend:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/feat/supabase-postgres-vercel'
    steps:
      - uses: actions/checkout@v4
      - name: Deploy to Ija
        uses: appleboy/ssh-action@v1
        with:
          host: ${{ secrets.IJA_HOST }}
          username: ${{ secrets.IJA_USER }}
          key: ${{ secrets.IJA_SSH_KEY }}
          script: |
            cd /home/ijadeveloperscom/repositories/ocg-website-rebuild
            git pull origin feat/supabase-postgres-vercel
            ./deploy-frontend-ija.sh

  deploy-api:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/feat/supabase-postgres-vercel'
    steps:
      - uses: actions/checkout@v4
      - name: Deploy to Wanchi
        uses: appleboy/ssh-action@v1
        with:
          host: ${{ secrets.WANCHI_HOST }}
          username: ${{ secrets.WANCHI_USER }}
          key: ${{ secrets.WANCHI_SSH_KEY }}
          script: |
            cd /home/<WANCHI_USER>/repositories/ocg-website-rebuild
            git pull origin feat/supabase-postgres-vercel
            cd backend && npm ci && npm run build
            npx prisma migrate deploy
            npx prisma generate
            # Restart Node.js app via cPanel API or PM2
```

### SSH Deploy Keys Setup
```bash
# On each server, generate deploy key
ssh-keygen -t ed25519 -f ~/.ssh/ocg-deploy-key -N ""

# Add public key to GitHub repo: Settings → Deploy keys → Add deploy key
# Title: "Ija Developer Frontend Deploy" / "Wanchi Dandi API Deploy"
# Allow write access: NO (read-only)
```

---

## 8. Environment Variables Reference

### Ija Developer (Frontend) - `/home/ijadeveloperscom/ocg-staging.ijadevelopers.com/.env`
```bash
OCG_API_URL=https://ocg.wanchi-dandi.com/api/v1
```

### Wanchi Dandi (Backend) - `/home/<USER>/repositories/ocg-website-rebuild/backend/.env`
```bash
# Application
NODE_ENV=production
PORT=3100
LOG_LEVEL=info

# Production URLs
PUBLIC_APP_URL=https://ocg-staging.ijadevelopers.com
API_PUBLIC_URL=https://ocg.wanchi-dandi.com/api/v1
CORS_ORIGINS=https://ocg-staging.ijadevelopers.com,https://www.ocg-staging.ijadevelopers.com
COOKIE_SECURE=true
LOG_LEVEL=info

# MySQL Database (Wanchi cPanel)
DATABASE_URL="mysql://cpaneluser_dbuser:password@localhost:3306/cpaneluser_dbname"
DATABASE_CONNECTION_LIMIT=5

# Admin Bootstrap
ADMIN_NAME="OCG Administrator"
ADMIN_EMAIL="admin@ocg.et"
ADMIN_PASSWORD="your_secure_password_min_12_chars"

# Email (optional)
SMTP_HOST=mail.wanchi-dandi.com
SMTP_PORT=465
SMTP_SECURE=true
SMTP_USER=noreply@wanchi-dandi.com
SMTP_PASSWORD=your_smtp_password
SMTP_FROM="OCG Website <noreply@wanchi-dandi.com>"
EXPOSE_PASSWORD_RESET=false

# File Upload
UPLOAD_MAX_BYTES=10485760

# Storage (local filesystem)
STORAGE_LOCAL_ROOT=/home/WANCHI_CPANEL_USER/repositories/ocg-website-rebuild/backend/storage

# Session
SESSION_TTL_HOURS=8
PASSWORD_RESET_TTL_MINUTES=30
```

### URL Encoding for Passwords
```bash
# Special characters in DATABASE_URL password must be URL-encoded:
# $ → %24    @ → %40    # → %23    ! → %21
# * → %2A    ( → %28    ) → %29    % → %25
# Space → %20   + → %2B   = → %3D

# Example: Pass$word!@# → Pass%24word%21%40%23
```

---

## 10. Complete Deployment Checklist

### Pre-Deployment
- [ ] All tests pass locally: `npm run build && npm run build:admin && npm run test:php`
- [ ] Backend builds without TypeScript errors
- [ ] Prisma schema validated: `npx prisma validate`
- [ ] MySQL baseline migration created and committed
- [ ] Environment variable templates updated (`.env.example`)
- [ ] Deployment documentation updated

### Ija Developer Deployment
- [ ] Pull latest code on Ija server
- [ ] Run `npm run build` for frontend
- [ ] Deploy to document root (preserve storage/uploads)
- [ ] Set `OCG_API_URL=https://ocg.wanchi-dandi.com/api/v1` in `.env`
- [ ] Verify website loads at `https://ocg-staging.ijadevelopers.com/`
- [ ] Verify admin interface at `https://ocg-staging.ijadevelopers.com/admin/`
- [ ] Test API calls from frontend to Wanchi API

### Wanchi Dandi Deployment
- [ ] Create MySQL database and user in cPanel
- [ ] Configure `DATABASE_URL` with URL-encoded password
- [ ] Set up Node.js app in cPanel (Node 22, production, `dist/server.js`)
- [ ] Set all environment variables in cPanel Node.js Selector
- [ ] Clone repository, `npm ci`, `npm run build`
- [ ] Run `npx prisma migrate deploy` and `npx prisma generate`
- [ ] Run `npm run bootstrap:admin:secure` (enter password: `22441Ggaa1!`)
- [ ] Configure cPanel Node.js app: startup file `dist/server.js`, port from `PORT` env
- [ ] Restart Node.js application
- [ ] Verify API health: `curl https://ocg.wanchi-dandi.com/api/v1/health`
- [ ] Test admin login at `https://ocg-staging.ijadevelopers.com/admin/`

### DNS and SSL
- [ ] Configure DNS for `ocg.wanchi-dandi.com` → Wanchi server IP
- [ ] SSL certificate for `ocg.wanchi-dandi.com` (AutoSSL or Let's Encrypt)
- [ ] SSL certificate for `ocg-staging.ijadevelopers.com` (already exists)
- [ ] Verify HTTPS works on both domains

### Post-Deployment Verification
- [ ] `curl https://ocg.wanchi-dandi.com/api/v1/health` → `{"status":"ok"}`
- [ ] Admin login works at `https://ocg-staging.ijadevelopers.com/admin/`
- [ ] Cross-domain cookies work (check browser DevTools)
- [ ] CSRF token works (create/edit content in admin)
- [ ] File upload works in admin
- [ ] Public website loads correctly
- [ ] API rate limiting works
- [ ] CORS headers correct

---

## 11. Rollback Procedure

### Frontend (Ija Developer)
```bash
# Quick rollback to previous Git commit
cd /home/ijadeveloperscom/repositories/ocg-website-rebuild
git log --oneline -5  # Find previous commit
git checkout <previous-commit-hash>
./deploy-frontend-ija.sh

# Or restore from backup
rsync -av /home/ijadeveloperscom/backups/20240115_143000/ /home/ijadeveloperscom/ocg-staging.ijadevelopers.com/
```

### API Backend (Wanchi Dandi)
```bash
# Rollback Git
cd /home/<USER>/repositories/ocg-website-rebuild
git log --oneline -5
git checkout <previous-commit-hash>
cd backend && npm ci && npm run build
npx prisma migrate deploy  # If migration was rolled back too

# Restart Node.js app in cPanel

# If database migration needs rollback:
npx prisma migrate resolve --rolled-back <migration-name>
npx prisma migrate deploy
```

### Database Rollback
```bash
# Only if migration was applied and needs reversal
npx prisma migrate resolve --rolled-back 20261130000000_mysql_baseline
# Then re-apply if needed:
npx prisma migrate deploy
```

---

## 12. Troubleshooting

### Common Issues

| Issue | Cause | Solution |
|-------|-------|----------|
| `ERR_DLOPEN_FAILED` on `argon2` | GLIBC 2.28 incompatibility | Use `@node-rs/argon2` (already done) |
| `P1001` / `P2021` Prisma errors | Database connection failed | Check `DATABASE_URL`, MySQL user privileges, host/port |
| `403 ORIGIN_NOT_ALLOWED` | CORS misconfiguration | Check `CORS_ORIGINS` includes frontend origin |
| `CSRF_INVALID` | CSRF token mismatch | Check cookie domain, SameSite, Secure flags |
| `INVALID_CREDENTIALS` | Wrong password or user not found | Check admin bootstrap, password hash |
| `pool failed to retrieve connection` | Database connection pool exhausted | Check `DATABASE_CONNECTION_LIMIT`, MySQL `max_connections` |
| `ENOENT: no such file or directory` | Missing storage directory | Create `STORAGE_LOCAL_ROOT` directories |
| `EAGAIN` during npm install | Process limit exceeded | Use `npm ci --prefer-offline --no-audit --no-fund` |

### Debug Commands
```bash
# Check API health
curl -v https://ocg.wanchi-dandi.com/api/v1/health

# Test login
curl -X POST https://ocg.wanchi-dandi.com/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -H "Origin: https://ocg-staging.ijadevelopers.com" \
  -d '{"email":"admin@ocg.et","password":"your_password"}' -v

# Check cookies
curl -v -c cookies.txt -b cookies.txt \
  -H "Origin: https://ocg-staging.ijadevelopers.com" \
  https://ocg.wanchi-dandi.com/api/v1/auth/me

# Check database
mysql -u cpaneluser_ocg_admin -p -h localhost cpaneluser_ocg_cms -e "SHOW TABLES;"

# Check Node.js logs
tail -f /home/<USER>/logs/passenger.log

# Check Prisma migration status
npx prisma migrate status
```

---

## 13. Security Checklist

- [ ] All passwords use Argon2id (memoryCost: 19456, timeCost: 2, parallelism: 1)
- [ ] Cookies: `Secure: true`, `SameSite: None`, `HttpOnly: true` (session), `HttpOnly: false` (CSRF)
- [ ] CORS: Specific origins only, no wildcards, `credentials: true`
- [ ] CSRF: Double-submit cookie pattern, required for mutations
- [ ] Rate limiting: 600 req/15min per IP on API
- [ ] Helmet.js security headers enabled
- [ ] File upload validation: MIME type, size limit, extension
- [ ] SQL injection prevention: Prisma ORM (parameterized queries)
- [ ] XSS prevention: Helmet CSP, input sanitization
- [ ] HTTPS enforced on both domains
- [ ] Admin passwords require 12+ characters
- [ ] Password reset tokens expire in 30 minutes
- [ ] Sessions expire in 8 hours
- [ ] Audit logging for all admin actions
- [ ] No secrets in Git history or code
- [ ] `.env` files in `.gitignore`
- [ ] Database user has minimal required privileges

---

## 14. Future Updates Workflow

### Frontend Only Changes (Ija Only)
```bash
# Local
git add . && git commit -m "feat: update homepage hero"
git push origin feat/supabase-postgres-vercel

# Ija server
cd /home/ijadeveloperscom/repositories/ocg-website-rebuild
git pull origin feat/supabase-postgres-vercel
./deploy-frontend-ija.sh
```

### Backend Changes (Wanchi Only)
```bash
# Local
git add . && git commit -m "feat: add project filter API"
git push origin feat/supabase-postgres-vercel

# Wanchi server
cd /home/<USER>/repositories/ocg-website-rebuild
git pull origin feat/supabase-postgres-vercel
cd backend && npm ci && npm run build
npx prisma migrate deploy  # If schema changed
npx prisma generate
# Restart Node.js app in cPanel
```

### Database Schema Changes
```bash
# Local development
cd backend
npx prisma migrate dev --name "add_project_budget_field"
# This creates a new migration file

# Commit and push
git add . && git commit -m "feat: add project budget field"
git push origin feat/supabase-postgres-vercel

# Wanchi deployment
cd backend
npx prisma migrate deploy
npx prisma generate
```

---

*Document version: 1.0 | Last updated: 2026-12-01 | Branch: feat/supabase-postgres-vercel*