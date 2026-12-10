# EMSUNDECOR Database Backup & Import Guide

## 📦 Database Information

- **Backup Date:** December 10, 2026
- **Database Name:** wordpress
- **Database Size:** 1.44 MB
- **File Name:** `emsundecor_production_2026-12-10_21-36-21.sql`

## ✅ What's Included in This Backup

This database backup includes:

### 1. **Vietnamese Translations** 🇻🇳
   - ✅ All product pages translated to Vietnamese
   - ✅ Category pages with Vietnamese labels
   - ✅ Product review tabs: "Đánh giá" (Reviews)
   - ✅ Product description tabs: "Mô tả" (Description)
   - ✅ Category metadata: "Danh mục:" (Category:)
   - ✅ Sort options in Vietnamese
   - ✅ "Thêm vào giỏ hàng" (Add to cart) button

### 2. **Products & Categories**
   - All products from the local development environment
   - Product categories and associations
   - Product metadata and descriptions

### 3. **WordPress Configuration**
   - Theme: emsundecor
   - Plugins: WooCommerce, and other installed plugins
   - Pages, posts, and custom content
   - Menu structure and navigation

### 4. **Customizations**
   - Custom theme files with Vietnamese translations
   - WooCommerce template overrides:
     - `woocommerce/single-product/meta.php` - Category field translation
     - `woocommerce/single-product/tabs/tabs.php` - Tab title translations
   - PHP filters for string translation in `functions.php`

## 📥 How to Import to Production

### Method 1: Using phpMyAdmin (Recommended)

1. **Login to phpMyAdmin** on your production server
2. **Create a New Database** (if not already created):
   - Database name: `jsglguudhosting_emsundecor` (or your existing DB name)
   - Collation: `utf8mb4_unicode_520_ci`

3. **Import the SQL File:**
   - Click on the database name
   - Go to the **"Import"** tab
   - Click **"Choose File"** and select `emsundecor_production_2026-12-10_21-36-21.sql`
   - Leave all settings as default
   - Click **"Import"**

4. **Verify the Import:**
   - Check that all tables are present
   - Verify products and categories are there

### Method 2: Using Command Line (SSH)

```bash
# SSH into your production server
ssh user@your-domain.com

# Navigate to your WordPress directory
cd /home/jsglguudhosting/public_html

# Import the database (replace credentials as needed)
mysql -u jsglguudhosting_emsundecor -p jsglguudhosting_emsundecor < emsundecor_production_2026-12-10_21-36-21.sql

# When prompted, enter your MySQL password
```

### Method 3: Using WordPress Plugins

1. **Install a backup plugin** like:
   - UpdraftPlus
   - BackWPup
   - WordPress Backup

2. **Upload the SQL file** through the plugin interface
3. **Follow the plugin's import wizard**

## ⚠️ Important Before Importing

### 1. **Backup Existing Production Database**
```bash
# Create a backup of your current production database first
mysqldump -u username -p database_name > backup_production_current.sql
```

### 2. **Update WordPress URLs** (If Domain Changed)
If your production domain is different from the development URL (localhost), you need to update:

1. Go to **Settings > General** in WordPress admin
2. Update:
   - WordPress Address (URL): `https://your-domain.com`
   - Site Address (URL): `https://your-domain.com`

Or use this SQL command before importing:
```sql
UPDATE wp_options SET option_value = 'https://your-production-domain.com' WHERE option_name = 'siteurl';
UPDATE wp_options SET option_value = 'https://your-production-domain.com' WHERE option_name = 'home';
```

### 3. **Update WordPress Config**
Ensure your production `wp-config.php` has correct database credentials:
```php
define('DB_NAME', 'jsglguudhosting_emsundecor');
define('DB_USER', 'jsglguudhosting_username');
define('DB_PASSWORD', 'your_password');
define('DB_HOST', 'localhost');
```

### 4. **Flush WordPress Cache** (After Import)
1. Clear all caches in your server/CDN
2. Clear WordPress cache (if using caching plugins)
3. Restart PHP-FPM or Apache

## 🔄 Post-Import Verification

After importing, verify everything works:

### 1. **Check Product Pages**
```
✅ Visit https://your-domain.com/san-pham/
✅ Check Vietnamese labels are showing
✅ Verify "Danh mục:", "Đánh giá", "Mô tả" tabs
```

### 2. **Check Admin Panel**
```
✅ Login to WordPress admin
✅ Verify all products are there
✅ Check categories and product relationships
✅ Verify WooCommerce settings
```

### 3. **Check Search Engines**
```
✅ Run Google Search Console crawl
✅ Check for any broken links
✅ Verify 404 errors are handled
```

## 🔐 Security Checklist

- [ ] Change all admin passwords
- [ ] Update WordPress administrator email
- [ ] Disable WordPress debug mode if enabled
- [ ] Update all plugin licenses
- [ ] Configure SSL/HTTPS properly
- [ ] Set up proper file permissions
- [ ] Configure backups on production

## 📋 Database Tables Included

The backup includes all standard WordPress tables plus WooCommerce tables:

- `wp_options` - WordPress settings
- `wp_posts` - Pages, posts, and products
- `wp_postmeta` - Post metadata
- `wp_users` - WordPress users
- `wp_usermeta` - User metadata
- `wp_terms` - Categories and tags
- `wp_term_relationships` - Term to post relationships
- `wp_term_taxonomy` - Term type info
- `wp_woocommerce_*` - All WooCommerce tables
- And other plugin tables...

## 🆘 Troubleshooting

### Import Fails with "Access Denied"
- Check database user permissions
- Verify credentials in wp-config.php
- Ensure database user can create/drop tables

### "1030: Got error from storage engine" Error
- Check MySQL max_allowed_packet setting
- Try importing via command line instead of phpMyAdmin
- Split the SQL file into smaller chunks

### Products Not Showing After Import
- Flush WordPress cache
- Regenerate product permalinks: Settings > Permalinks > Save Changes
- Check product categories are linked properly

### Wrong Site URL Issues
1. Use wp-cli:
   ```bash
   wp option update siteurl 'https://your-domain.com'
   wp option update home 'https://your-domain.com'
   ```

2. Or via SQL:
   ```sql
   UPDATE wp_options SET option_value = 'https://your-domain.com' WHERE option_name IN ('siteurl', 'home');
   ```

## 📞 Support

If you encounter any issues:
1. Check the WordPress error log: `/var/log/apache2/error.log`
2. Enable debug mode in `wp-config.php`:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);
   ```
3. Check the debug log: `/wp-content/debug.log`

## ✨ Next Steps After Import

1. **Verify all pages load correctly**
2. **Test all forms and functionality**
3. **Run Google PageSpeed Insights**
4. **Test on mobile devices**
5. **Verify email notifications work**
6. **Set up automated backups**
7. **Configure CDN if using one**
8. **Set up monitoring/alerting**

---

**Backup Created:** 2026-12-10 21:36:22 UTC  
**Local Environment:** WordPress with Docker  
**Production Database:** Ready for import to emsundecor.com  
