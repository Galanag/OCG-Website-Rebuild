# OCG Website — cPanel MySQL Deployment Guide

This guide covers deploying the OCG Website Rebuild to a Yegara cPanel hosting account with MySQL database.

## Prerequisites

- cPanel hosting account with Node.js 22 support
- MySQL database access in cPanel
- SSH or Terminal access to cPanel (for running migrations)

## 1. Create MySQL Database and User

1. Log into cPanel
2. Go to **MySQL Databases**
3. Create a new database (e.g., `ocg_cms`)
4. Create a database user with strong password
5. Add user to database with **All Privileges**
6. Note down:
   - Database name (e.g., `cpaneluser_ocg_cms`)
   - Username (e.g., `cpaneluser_ocg_admin`)
   - Password
   - Host: `localhost` (or the MySQL host shown in cPanel)

## 2. Configure Environment Variables

Create `backend/.env` on the server:

```env
# Application
NODE_ENV=production
PORT=3100
LOG_LEVEL=info

# Public URLs
PUBLIC_APP_URL=https://your-domain.com
API_PUBLIC_URL=https://your-domain.com/api/v1
CORS_ORIGINS=https://your-domain.com,https://www.your-domain.com
COOKIE_SECURE=true
LOG_LEVEL=info

# MySQL Database
# Format: mysql://USERNAME:PASSWORD@HOST:3306/DATABASE
# Special characters in password must be URL-encoded:
# $ -> %24, @ -> %40, # -> %23, ! -> %21, etc.
DATABASE_URL="mysql://cpaneluser_ocg_admin:your_encoded_password@localhost:3306/cpaneluser_ocg_cms"

DATABASE_CONNECTION_LIMIT=5

# Admin Bootstrap
ADMIN_NAME="OCG Administrator"
ADMIN_EMAIL="admin@ocg.et"
ADMIN_PASSWORD="your_secure_password_min_12_chars"

# Email (optional - configure if using SMTP)
SMTP_HOST=mail.your-domain.com
SMTP_PORT=465
SMTP_SECURE=true
SMTP_USER=noreply@your-domain.com
SMTP_PASSWORD=your_smtp_password
SMTP_FROM="OCG Website <noreply@your-domain.com>"
EXPOSE_PASSWORD_RESET=false

# File Upload
UPLOAD_MAX_BYTES=10485760

# Storage (local only)
STORAGE_LOCAL_ROOT=/home/cpaneluser/ocg-storage

# Session
SESSION_TTL_HOURS=8
PASSWORD_RESET_TTL_MINUTES=30
```

**Important**: URL-encode special characters in the password:
- `$` → `%24`
- `@` → `%40`
- `#` → `%23`
- `!` → `%21`
- `*` → `%2A`
- `(` → `%28`
- `)` → `%29`

Example: `Pass$word!` → `Pass%24word%21`

## 3. Deploy Files

### Option A: Using cPanel File Manager
1. Upload the entire project to `/home/cpaneluser/ocg-website`
2. Ensure `backend/.env` is created with the production values above

### Option B: Using Git (recommended)
```bash
# On server
cd /home/cpaneluser
git clone -b feat/supabase-postgres-vercel https://github.com/your-org/OCG-Website-Rebuild.git ocg-website
cd ocg-website
```

## 4. Install Dependencies and Build

```bash
# Frontend
cd /home/cpaneluser/ocg-website
npm ci
npm run build

# Admin
cd admin
npm ci
npm run build

# Backend
cd ../backend
npm ci
npm run build
```

## 5. Run Database Migrations

```bash
cd /home/cpaneluser/ocg-website/backend

# Apply the baseline migration
npx prisma migrate deploy

# Generate Prisma client
npx prisma generate

# Verify migration status
npx prisma migrate status
```

Expected output:
```
Database schema is up to date!
```

## 6. Create First Administrator

```bash
cd /home/cpaneluser/ocg-website/backend

# Run the secure bootstrap script (interactive hidden password prompt)
npx tsx prisma/bootstrap-admin-secure.ts
# Enter password when prompted (min 12 chars, hidden input)
# Confirm password

# Or use the npm script:
# npm run bootstrap:admin:secure
```

The script will:
1. Create roles (SUPER_ADMIN, ADMINISTRATOR, EDITOR, CONTENT_MANAGER, etc.)
2. Create admin user `admin@ocg.et` with SUPER_ADMIN role
3. Set `mustChangePassword: true` to force password change on first login
4. **Refuses to overwrite** an existing administrator; prompts for confirmation before updating

**Do not hardcode passwords.** The script prompts for a password interactively with hidden input.

## 7. Configure Node.js Application in cPanel

1. Go to **Setup Node.js App** in cPanel
2. Click **Create Application**
3. Configure:
   - Node.js version: **22** (or latest 22.x available)
   - Application mode: **production**
   - Application root: `/home/cpaneluser/ocg-website/backend`
   - Application URL: `api.your-domain.com` (or subdirectory)
   - Application startup file: `dist/server.js`
   - Passenger log file: `/home/cpaneluser/logs/passenger.log`
4. Environment Variables: Add all variables from your `.env` file
4. Click **Create**
5. Click **Run NPM Install** (or run `npm ci` manually in terminal)
5. Click **Restart**

## 8. Configure PHP Website

1. Point the main domain document root to `/home/cpaneluser/ocg-website` (or `/home/cpaneluser/ocg-website/public` if using a public folder)
2. Ensure PHP 8.2+ is selected
3. Verify `.htaccess` rewrite rules work

## 9. Verify Deployment

### API Health Check
```bash
curl https://api.your-domain.com/api/v1/health
# Expected: {"status":"ok"}
```

### Admin Login
1. Visit `https://your-domain.com/admin/`
2. Login with:
   - Email: `admin@ocg.et`
   - Password: (the one you set during bootstrap)
3. You should be prompted to change password on first login

### Test Admin Dashboard
- Verify dashboard loads with stats
- Test creating a project
- Test media upload
- Test creating an announcement

### Test Public Pages
- Homepage: `https://your-domain.com/`
- About: `https://your-domain.com/about.php`
- Projects: `https://your-domain.com/projects.php`
- Contact: `https://your-domain.com/contact.php`

## 10. Post-Deployment Checklist

- [ ] SSL certificate installed and working (HTTPS)
- [ ] API health endpoint returns 200 OK
- [ ] Admin login works with new password
- [ ] Password change on first login enforced
- [ ] Admin dashboard loads correctly
- [ ] Media upload works (images and documents)
- [ ] Project creation works
- [ ] Announcement/News/Event creation works
- [ ] Contact form submits correctly
- [ ] Email notifications work (if configured)
- [ ] Mobile responsive layout works
- [ ] Admin dropdown navigation works
- [ ] PHP lint passes: `npm run test:php`
- [ ] Frontend build passes: `npm run build`
- [ ] Admin build passes: `npm run build:admin`

## Troubleshooting

### Migration Fails
```bash
# Check migration status
npx prisma migrate status

# If migration fails, check the error and fix the SQL
# For MySQL, ensure utf8mb4 collation is used
```

### Database Connection Issues
- Verify `DATABASE_URL` format: `mysql://user:password@host:3306/db`
- Check special characters are URL-encoded
- Verify MySQL user has all privileges on the database
- Check MySQL server is running and accessible

### Admin Login Fails
- Verify admin user exists: `npx tsx -e "require('./dist/prisma/client').prisma.user.findFirst({where:{email:'admin@ocg.et'}}).then(console.log)"`
- Check password hash is Argon2id format
- Verify `SUPER_ADMIN` role exists and is assigned
- Ensure bootstrap was run: `npx tsx prisma/bootstrap-admin-secure.ts` (or `npm run bootstrap:admin:secure`)

### File Upload Issues
- Check `STORAGE_LOCAL_ROOT` path exists and is writable
- Verify `UPLOAD_MAX_BYTES` is sufficient
- Check PHP `upload_max_filesize` and `post_max_size` in cPanel PHP settings

### Node.js App Won't Start
- Check Node.js version is 22.x in cPanel
- Check `dist/server.js` exists (run `npm run build`)
- Check Passenger logs in cPanel
- Verify `DATABASE_URL` is correct

## Maintenance

### Backup Database
```bash
mysqldump -u cpaneluser_ocg_admin -p cpaneluser_ocg_cms > backup_$(date +%Y%m%d).sql
```

### Update Application
```bash
git pull origin feat/supabase-postgres-vercel
npm ci
npm run build
cd backend && npm ci && npm run build
npx prisma migrate deploy
npx prisma generate
# Restart Node.js app in cPanel
```

### Logs
- API logs: Check cPanel Passenger logs or `console.log` output
- PHP errors: Check cPanel Error Logs
- Audit logs: Available in admin dashboard → Audit Log

## Security Notes

- Never commit `.env` files with real credentials
- Rotate admin password after first login
- Regularly update npm dependencies: `npm audit fix`
- Monitor audit logs for suspicious activity
- Keep MySQL and Node.js versions updated
- Use strong passwords for database and admin accounts
- Enable `COOKIE_SECURE=true` in production
- Set `EXPOSE_PASSWORD_RESET=false` in production

---

*Document version: 1.0 | Last updated: 2026-11-30*