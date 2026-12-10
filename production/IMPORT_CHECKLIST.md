# 📋 EMSUNDECOR Production Import Checklist

## Pre-Import Checklist ✓

### Database Backup
- [ ] **CRITICAL**: Backup your current production database
  ```bash
  mysqldump -u username -p database_name > backup_$(date +%Y%m%d).sql
  ```
- [ ] Store backup in a safe location
- [ ] Verify backup file size is reasonable

### Environment Verification
- [ ] Production server has SSH/phpMyAdmin access
- [ ] Database credentials are available
- [ ] Hosting provider confirmed database size limits
- [ ] File upload limits allow for SQL file (>1.4MB)
- [ ] WordPress admin login tested

### File Preparation
- [ ] Downloaded backup file: `emsundecor_production_2026-12-10_21-36-21.sql`
- [ ] File size verified: ~1.44 MB
- [ ] File integrity checked (not corrupted)
- [ ] All documentation files downloaded
  - [ ] PRODUCTION_READY.md
  - [ ] DATABASE_IMPORT_GUIDE.md
  - [ ] DATABASE_BACKUP_README.md

---

## Import Process Checklist ✓

### Method 1: phpMyAdmin (Recommended for < 2MB)

**Step 1: Prepare Database**
- [ ] Login to hosting control panel (cPanel, Plesk, etc.)
- [ ] Open phpMyAdmin
- [ ] Create new database: `jsglguudhosting_emsundecor`
  - Database name: `jsglguudhosting_emsundecor`
  - Collation: `utf8mb4_unicode_520_ci`
- [ ] Create database user (if needed)
- [ ] Grant all privileges to user
- [ ] Select the database (should be empty)

**Step 2: Import SQL File**
- [ ] Click on "Import" tab in phpMyAdmin
- [ ] Click "Choose File" button
- [ ] Select: `emsundecor_production_2026-12-10_21-36-21.sql`
- [ ] Leave settings at default
- [ ] Scroll to bottom
- [ ] Click "Import" button
- [ ] Wait for completion (may take 1-2 minutes)
- [ ] Check for success message

**Step 3: Verify Import**
- [ ] Check phpMyAdmin shows tables loaded
- [ ] Count tables (should be 100+)
- [ ] Click on `wp_posts` table
- [ ] Verify products are there (should see 50+ rows)
- [ ] Click on `wp_options` table
- [ ] Spot check some options are present

### Method 2: SSH/Command Line (Recommended for > 2MB)

**Step 1: Connect via SSH**
- [ ] Open terminal/SSH client
- [ ] Connect to server: `ssh user@your-domain.com`
- [ ] Navigate to home: `cd ~`

**Step 2: Upload SQL File**
- [ ] Upload file via SFTP or SCP
  ```bash
  scp emsundecor_production_2026-12-10_21-36-21.sql user@your-domain.com:~
  ```
- [ ] Verify file uploaded
  ```bash
  ls -lh emsundecor_production_2026-12-10_21-36-21.sql
  ```

**Step 3: Import Database**
- [ ] Get database credentials from wp-config.php
  ```bash
  grep "DB_" wp-config.php
  ```
- [ ] Import SQL file
  ```bash
  mysql -h localhost -u username -p database_name < emsundecor_production_2026-12-10_21-36-21.sql
  ```
- [ ] Enter password when prompted
- [ ] Wait for completion (should take 30-60 seconds)
- [ ] No error messages should appear

**Step 4: Verify Import**
- [ ] Check table count
  ```bash
  mysql -u username -p database_name -e "SHOW TABLES;" | wc -l
  ```
- [ ] Should show 100+ tables
- [ ] Check product count
  ```bash
  mysql -u username -p database_name -e "SELECT COUNT(*) FROM wp_posts WHERE post_type='product';"
  ```
- [ ] Should show 50+ products

### Method 3: Hosting Control Panel

- [ ] Login to hosting control panel
- [ ] Find "Database" or "MySQL" section
- [ ] Select database
- [ ] Look for "Import" or "Restore" option
- [ ] Upload SQL file
- [ ] Follow wizard steps
- [ ] Confirm import completion

---

## Post-Import Configuration ✓

### Critical: Update Site URL

**Via WordPress Admin (Easiest)**
1. [ ] Open WordPress login: `https://your-domain.com/wp-admin`
2. [ ] Enter production admin credentials
3. [ ] Go to: **Settings** > **General**
4. [ ] Update:
   - **WordPress Address (URL)**: `https://emsundecor.com`
   - **Site Address (URL)**: `https://emsundecor.com`
5. [ ] Click **Save Changes**
6. [ ] WordPress may prompt you to login again
7. [ ] Re-login with updated URL

**Via SSH (Alternative)**
```bash
wp option update siteurl 'https://emsundecor.com'
wp option update home 'https://emsundecor.com'
```

**Via SQL (Last Resort)**
```bash
mysql -u username -p database_name << EOF
UPDATE wp_options SET option_value = 'https://emsundecor.com' WHERE option_name = 'siteurl';
UPDATE wp_options SET option_value = 'https://emsundecor.com' WHERE option_name = 'home';
EOF
```

### Database Configuration
- [ ] Verify `wp-config.php` database credentials are correct
- [ ] Check database connection works
- [ ] Verify file permissions: `755` for directories, `644` for files

### Cache Clearing
- [ ] Disable cache plugins temporarily (if any)
- [ ] Clear WordPress cache
- [ ] Clear server/CDN cache
- [ ] Clear browser cache (Ctrl+Shift+Delete)
- [ ] Clear DNS cache (if applicable)

### Plugin Verification
- [ ] Check all plugins are active
- [ ] Check for plugin updates needed
- [ ] Verify WooCommerce is activated
- [ ] Check plugin settings are intact

---

## Post-Import Testing ✓

### Frontend Testing
- [ ] [ ] Homepage loads correctly
- [ ] [ ] Product pages load
- [ ] [ ] Category pages load
- [ ] [ ] Search functionality works
- [ ] [ ] Vietnamese text displays correctly
  - [ ] "Danh mục:" shows in product details
  - [ ] "Đánh giá" shows in tabs
  - [ ] "Mô tả" shows in tabs
  - [ ] "Thêm vào giỏ hàng" shows on buttons
- [ ] [ ] Add to cart works
- [ ] [ ] Product images display
- [ ] [ ] No broken links (404 errors)

### Admin Panel Testing
- [ ] [ ] WordPress admin accessible
- [ ] [ ] All products visible in product list
- [ ] [ ] All categories visible
- [ ] [ ] Can edit products
- [ ] [ ] Can view orders (if any)
- [ ] [ ] Settings are correct
- [ ] [ ] Permalinks working (should be `/%postname%/`)

### Technical Testing
- [ ] [ ] No PHP errors in error log
- [ ] [ ] No MySQL errors
- [ ] [ ] Database size is ~1.4MB
- [ ] [ ] All 100+ tables present
- [ ] [ ] No warnings in WordPress debug log
- [ ] [ ] Site is responsive on mobile
- [ ] [ ] All CSS/JS files loading
- [ ] [ ] Images optimized and loading

### WooCommerce Testing
- [ ] [ ] Product categories working
- [ ] [ ] Sorting options working
- [ ] [ ] Product filters working (if any)
- [ ] [ ] Cart functionality working
- [ ] [ ] Checkout page accessible
- [ ] [ ] Payment options showing

---

## Security Hardening ✓

### Passwords
- [ ] Change WordPress admin password
- [ ] Change MySQL user password
- [ ] Change FTP/SFTP password
- [ ] Update all plugin API keys
- [ ] Update any service integrations

### Configuration
- [ ] Disable WordPress debug mode
  ```php
  define('WP_DEBUG', false);
  ```
- [ ] Update admin email address
  - Settings > General > Admin Email
- [ ] Verify HTTPS is active on entire site
- [ ] Set up SSL certificate (if not already)
- [ ] Enable 404 error logging
- [ ] Configure security headers

### Backups
- [ ] Setup automated database backups
  - Daily or weekly schedule
  - Store off-site (not on hosting server)
  - Verify backups are working
- [ ] Setup automated file backups
- [ ] Test backup restoration process

---

## Performance Optimization ✓

### Database
- [ ] Run WordPress database repair
  ```php
  define('WP_ALLOW_REPAIR', true);
  // Then visit: https://your-domain.com/wp-admin/maint/repair.php
  ```
- [ ] Optimize database tables
  ```bash
  mysqlcheck -u username -p database_name -o
  ```

### Caching
- [ ] Install caching plugin (if not present)
- [ ] Configure page caching
- [ ] Configure object caching
- [ ] Configure browser caching

### CDN (Optional)
- [ ] Configure CDN if available
- [ ] Add CSS/JS to CDN
- [ ] Purge CDN cache

---

## Final Verification ✓

### Live Checks
- [ ] [ ] Visit main website URL
- [ ] [ ] All pages load in < 3 seconds
- [ ] [ ] No console errors in browser
- [ ] [ ] All navigation works
- [ ] [ ] All forms work
- [ ] [ ] Email notifications work (send test)
- [ ] [ ] Contact form works

### Search Engines
- [ ] [ ] Google Search Console shows no errors
- [ ] [ ] Robots.txt configured properly
- [ ] [ ] Sitemap.xml exists and works
- [ ] [ ] No noindex tags on main pages

### Monitor
- [ ] [ ] Setup error logging
- [ ] [ ] Setup performance monitoring
- [ ] [ ] Setup uptime monitoring
- [ ] [ ] Configure email alerts

---

## Rollback Plan (If Issues)

**If import fails or causes issues:**

1. **Immediate Action**
   - [ ] Stop all users from accessing the site
   - [ ] Restore from production backup
     ```bash
     mysql -u username -p database_name < backup_production_current.sql
     ```
   - [ ] Notify users of issue
   - [ ] Investigate root cause

2. **Investigation**
   - [ ] Check error logs
   - [ ] Check database integrity
   - [ ] Check file permissions
   - [ ] Check for conflicts

3. **Reattempt**
   - [ ] Address root cause
   - [ ] Try import again
   - [ ] Verify thoroughly
   - [ ] Deploy carefully

---

## Success Criteria ✓

✅ Import is considered successful when:
- Database has 100+ tables
- 50+ products are present and visible
- All Vietnamese translations display correctly
- Site URL is correctly set
- WordPress admin works
- Frontend pages load correctly
- No error messages in logs
- All features function properly

---

## Documentation

For more information, see:
- **PRODUCTION_READY.md** - Overview
- **DATABASE_IMPORT_GUIDE.md** - Detailed instructions
- **DATABASE_BACKUP_README.md** - Quick reference

---

**Status:** Ready for production deployment  
**Backup Date:** 2026-12-10  
**Last Updated:** 2026-12-10 21:36:22 UTC

Estimated Time to Complete: 15-30 minutes  
Difficulty Level: Intermediate  
Support: Contact hosting provider if issues arise
