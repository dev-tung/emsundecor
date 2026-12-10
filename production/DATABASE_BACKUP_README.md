# EMSUNDECOR Production Database Files

## 📦 Database Backup Files

### Latest Backup (Ready for Production)
- **File:** `emsundecor_production_2026-12-10_21-36-21.sql`
- **Size:** 1.44 MB
- **Created:** December 10, 2026 at 21:36:22 UTC
- **Status:** ✅ Ready for import

## 📋 Quick Import Instructions

### For phpMyAdmin:
1. Login to your hosting control panel
2. Open phpMyAdmin
3. Create database: `jsglguudhosting_emsundecor`
4. Import file: `emsundecor_production_2026-12-10_21-36-21.sql`
5. Update wp-config.php with correct credentials
6. Update WordPress Settings > General with correct domain URL

### For Command Line (SSH):
```bash
mysql -u username -p database_name < emsundecor_production_2026-12-10_21-36-21.sql
```

## 🔄 What Changed from Production

### Translations Added (Vietnamese)
✅ All product pages
✅ Category pages  
✅ Review tabs ("Đánh giá")
✅ Description tabs ("Mô tả")
✅ Category field ("Danh mục:")
✅ Sort options
✅ Add to cart buttons

### Theme Files Modified
- `wp-content/themes/emsundecor/functions.php`
- `wp-content/themes/emsundecor/woocommerce/single-product/meta.php` (NEW)
- `wp-content/themes/emsundecor/woocommerce/single-product/tabs/tabs.php` (NEW)

### No Data Loss
✅ All products preserved
✅ All categories preserved
✅ All users preserved
✅ All settings preserved

## 📖 Full Guide
See `DATABASE_IMPORT_GUIDE.md` for detailed instructions

## ⚠️ Important
- **Always backup your current production database before importing**
- **Update the site URL in WordPress Settings after import**
- **Test thoroughly in staging before going live**
- **Clear all caches after import**

---
Created: 2026-12-10  
Environment: Local Development (Docker)  
Target: Production (emsundecor.com)
