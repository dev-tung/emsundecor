# 📝 WP-CONFIG Configuration Guide

## 📍 File Locations

### Local Development (Current)
```
\\wsl.localhost\Ubuntu\home\dev\projects\emsundecor\wp-config.php
```

### Production (What you need)
```
Your hosting server root: /home/username/public_html/wp-config.php
OR
Your hosting path: /var/www/html/wp-config.php
```

---

## 🎯 What is wp-config.php?

`wp-config.php` is the **main configuration file** for WordPress. It contains:
- ✅ Database connection settings
- ✅ Security keys and salts
- ✅ Debug settings
- ✅ Security configurations

---

## ⚠️ Important Notes

1. **This file is NOT included in git** (security reason - contains passwords)
2. **Each server has its own wp-config.php** with different database credentials
3. **You MUST create/update this on the production server** with production database info
4. **Local wp-config.php uses localhost, production must use real credentials**

---

## 📋 Steps to Configure for Production

### **Step 1: Get Your Hosting Credentials**

Contact your hosting provider or login to control panel to get:
- Database name: `jsglguudhosting_emsundecor`
- Database username: `jsglguudhosting_xxx` (from cPanel/Plesk)
- Database password: (should be provided by hosting)
- Database host: Usually `localhost` or `127.0.0.1`

### **Step 2: Prepare wp-config.php**

**Option A: Use our template (Recommended)**
```
File: wp-config-production-template.php
Location: production/ folder
```

Steps:
1. Download: `wp-config-production-template.php` from production folder
2. Open in text editor
3. Update these values:
   ```php
   define( 'DB_NAME', 'jsglguudhosting_emsundecor' );
   define( 'DB_USER', 'your_hosting_username' );
   define( 'DB_PASSWORD', 'your_hosting_password' );
   ```
4. Update security keys at: https://api.wordpress.org/secret-key/1.1/salt/
5. Copy all 8 keys and paste in the SECURITY section
6. Save as: `wp-config.php`

**Option B: Create from scratch**
```php
<?php
define( 'DB_NAME', 'jsglguudhosting_emsundecor' );
define( 'DB_USER', 'your_username' );
define( 'DB_PASSWORD', 'your_password' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// Copy 8 security keys from https://api.wordpress.org/secret-key/1.1/salt/
define( 'AUTH_KEY', '...' );
// ... etc

$table_prefix = 'wp_';
define( 'WP_DEBUG', false );
define( 'DISALLOW_FILE_EDIT', true );
define( 'FORCE_SSL_ADMIN', true );

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
?>
```

### **Step 3: Upload to Your Hosting**

Using FTP/SFTP or File Manager:
1. Connect to your hosting server
2. Navigate to website root directory (usually `public_html/` or `www/`)
3. Upload `wp-config.php` to the root directory
4. Set file permissions to `644` (not `777`!)

### **Step 4: Verify Database Credentials**

After uploading:
1. Go to: https://emsundecor.com
2. If you see WordPress setup page or website loads:
   - ✅ Database connection works!
3. If you get error "Can't connect to database":
   - ❌ Check credentials
   - ❌ Verify database name, user, password
   - ❌ Ask your hosting provider

---

## 🔐 Security Keys & Salts

These are **unique security phrases** that encrypt sensitive WordPress data.

### How to generate:
1. Visit: https://api.wordpress.org/secret-key/1.1/salt/
2. Copy all 8 lines from the page
3. Paste them in your wp-config.php replacing placeholder text

Example:
```php
define( 'AUTH_KEY',         'put your unique phrase here' );
```

Becomes:
```php
define( 'AUTH_KEY',         'o3r!!@q]a*u5z&7n#c9p$m2k(v)w-x=y+' );
```

**⚠️ Make each server have DIFFERENT keys!**

---

## ⚙️ Database Configuration Details

| Setting | Development (localhost) | Production (emsundecor.com) |
|---------|------------------------|-----------------------------|
| DB_NAME | wordpress | jsglguudhosting_emsundecor |
| DB_USER | wordpress | (from hosting panel) |
| DB_PASSWORD | wordpress_password | (from hosting panel) |
| DB_HOST | mysql (docker) or localhost | localhost or 127.0.0.1 |
| DB_CHARSET | utf8mb4 | utf8mb4 (MUST keep!) |

**⚠️ For Production: ALWAYS ask your hosting provider for exact database credentials!**

---

## 🆘 Common Issues & Solutions

### "Can't connect to database"
**Cause:** Wrong credentials or database doesn't exist  
**Fix:**
1. Double-check DB_NAME, DB_USER, DB_PASSWORD
2. Create database in hosting control panel
3. Verify credentials match

### "Authentication unique keys error"
**Cause:** Using placeholder keys from template  
**Fix:**
1. Visit: https://api.wordpress.org/secret-key/1.1/salt/
2. Replace all 8 key definitions with generated ones

### "File is not readable"
**Cause:** File permissions too restrictive  
**Fix:**
1. Set file permissions to: `644`
2. Owner: website user
3. Group: web server group

### "WordPress keeps redirecting to localhost"
**Cause:** Database still has localhost URLs  
**Fix:**
1. This is handled by our `emsundecor_production_emsundecor.com.sql` file
2. If issue persists, run SQL queries from DOMAIN_CHANGE_GUIDE.md

---

## 🔒 Security Best Practices

### In wp-config.php:
✅ Set `DISALLOW_FILE_EDIT` to `true`  
✅ Set `FORCE_SSL_ADMIN` to `true`  
✅ Set `FORCE_SSL_LOGIN` to `true`  
✅ Set `WP_DEBUG` to `false` (production only!)  

### File Permissions:
✅ wp-config.php: `644`  
✅ Other files: `644`  
✅ Directories: `755`  

### Backup:
✅ **Backup wp-config.php** before making changes  
✅ Store secure password separately  
✅ Never commit to git repository  

---

## 📋 Checklist Before Going Live

- [ ] Database created on hosting server
- [ ] Database credentials obtained
- [ ] wp-config.php file created with correct credentials
- [ ] Security keys generated and inserted
- [ ] wp-config.php uploaded to hosting
- [ ] File permissions set to 644
- [ ] Database imported (emsundecor_production_emsundecor.com.sql)
- [ ] Website accessible at https://emsundecor.com
- [ ] Admin panel accessible at https://emsundecor.com/wp-admin
- [ ] No "Can't connect" errors

---

## 🚀 Quick Reference

**For your hosting (Hosting 1):**
```
Database:  jsglguudhosting_emsundecor
User:      jsglguudhosting_xxx (ask hosting)
Password:  (from hosting email/panel)
Host:      localhost
```

**File to use:**
```
wp-config-production-template.php
```

**After updating:**
```
1. Save as: wp-config.php
2. Upload to: hosting root directory
3. Set permissions: 644
4. Test: https://emsundecor.com
```

---

**✅ Ready to configure!** 🚀
