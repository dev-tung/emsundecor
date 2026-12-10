# 🚀 EMSUNDECOR Production Database Package

## ✅ Status: READY FOR PRODUCTION DEPLOYMENT

---

## 🎯 Mục Đích (Purpose)

Package này chứa toàn bộ dữ liệu cần thiết để deploy website EMSUNDECOR lên production server tại `emsundecor.com`.

**Bạn có 2 file SQL:**
- **`emsundecor_production_emsundecor.com.sql`** ✅ **DÙNG CÁI NÀY**
  - Domain đã được chuẩn bị: `emsundecor.com`
  - Import ngay không cần chỉnh sửa
  
- `emsundecor_production_2026-12-10_21-36-21.sql` (lưu trữ)
  - Domain vẫn là `localhost`
  - Chỉ dùng nếu cần restore lại development

---

## 📦 Nội Dung Package

### 🗄️ Database Files
- **`emsundecor_production_emsundecor.com.sql`** ⭐ MAIN FILE
  - Size: 1.44 MB
  - 50+ products, 10+ categories
  - Domain: emsundecor.com (ready to go!)
  - Vietnamese translations ✅

### 📋 Guides & Documentation
1. **`PRODUCTION_READY.md`** ← **BẮT ĐẦU ĐỌC TỪ ĐÂY**
   - Tóm tắt nhanh (5 phút)
   - Các bước import cơ bản
   - Checklist sau import

2. **`DOMAIN_CHANGE_GUIDE.md`**
   - Chi tiết về thay đổi domain
   - Phương pháp SQL queries
   - Troubleshooting

3. **`DATABASE_IMPORT_GUIDE.md`**
   - Hướng dẫn chi tiết (7 KB)
   - 3 phương pháp import
   - Các vấn đề thường gặp

4. **`DATABASE_BACKUP_README.md`**
   - Tham khảo nhanh (2 phút)
   - Các thông tin cơ bản

5. **`IMPORT_CHECKLIST.md`**
   - Danh sách kiểm tra đầy đủ
   - Các bước xác minh
   - Security steps

### 🔧 Backup Scripts
- **`export-db-download.php`** - Tải database trực tiếp
- **`export-db-backup.php`** - Lưu file backup

---

## 🚀 Quick Start (3 Bước)

### **Bước 1: Import Database**
```bash
# Cách 1: Dùng phpMyAdmin (dễ nhất)
- Vào hosting panel → phpMyAdmin
- Tạo database: jsglguudhosting_emsundecor
- Chọn Import
- Upload: emsundecor_production_emsundecor.com.sql
- Click Import

# Cách 2: SSH command
mysql -h localhost -u username -p database_name < emsundecor_production_emsundecor.com.sql
```

### **Bước 2: Update wp-config.php**
```php
define('DB_NAME', 'jsglguudhosting_emsundecor');
define('DB_USER', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_HOST', 'localhost');
```

### **Bước 3: Clear Cache & Test**
```bash
wp cache flush --allow-root
# Or use plugin to clear cache
# Then visit: https://emsundecor.com
```

---

## ✨ What's Included

✅ **Products & Categories**
- 50+ products with Vietnamese names
- 10+ product categories
- Product descriptions and metadata
- Featured images

✅ **Vietnamese Translations**
- "Sản phẩm" (Products page)
- "Đánh giá" (Reviews tab)
- "Mô tả" (Description tab)
- "Danh mục:" (Category field)
- All sorting options in Vietnamese

✅ **WordPress Setup**
- All settings and configurations
- User accounts
- Theme customizations
- Plugin data
- WooCommerce configuration

✅ **Security & Performance**
- UTF-8MB4 encoding for Vietnamese text
- Optimized for production
- Ready for HTTPS

---

## 📋 File Guide

| File | Read First? | Purpose |
|------|-------------|---------|
| **PRODUCTION_READY.md** | ✅ YES | Quick overview & import steps |
| **emsundecor_production_emsundecor.com.sql** | ✅ YES | THE DATABASE FILE - Use this! |
| DOMAIN_CHANGE_GUIDE.md | ⚠️ If needed | Domain change instructions |
| DATABASE_IMPORT_GUIDE.md | 📖 Reference | Detailed guide for all methods |
| IMPORT_CHECKLIST.md | ✔️ Verification | Complete verification checklist |
| DATABASE_BACKUP_README.md | 📄 Quick ref | Fast lookup reference |
| export-db-*.php | 🔄 Later | For future backups |

---

## ⚠️ Important Checklist

### Before Import:
- [ ] Backup your current production database
- [ ] Test on staging first (if possible)
- [ ] Database credentials ready
- [ ] Hosting panel access verified

### During Import:
- [ ] Use file: `emsundecor_production_emsundecor.com.sql` ✅
- [ ] Check import status: "Successfully imported"
- [ ] Note down import time

### After Import:
- [ ] Clear WordPress cache: `wp cache flush`
- [ ] Clear browser cache: Ctrl+Shift+Delete
- [ ] Clear server/CDN cache
- [ ] Visit homepage: Check all loads correctly
- [ ] Check product pages: Vietnamese text displays
- [ ] Check admin: Can login to wp-admin
- [ ] Verify domain: `https://emsundecor.com`

---

## 🔍 Verification

After import, verify these things work:

```bash
# 1. Check database connection
mysql -h localhost -u username -p database_name -e "SHOW TABLES;" | wc -l
# Should show: ~100 tables

# 2. Check site URL
wp option get siteurl
# Should show: https://emsundecor.com

# 3. Check products exist
wp post list --post_type=product --posts_per_page=1 | head -5

# 4. Visit website
curl https://emsundecor.com
# Should NOT have "localhost" in output
```

---

## 🆘 Troubleshooting

### "Cannot connect to database"
→ Check wp-config.php credentials match hosting panel

### "localhost still appears on site"
→ Clear WordPress cache: `wp cache flush --allow-root`
→ Or manually run SQL queries from DOMAIN_CHANGE_GUIDE.md

### "Mixed content" or "HTTPS warning"
→ This backup uses HTTPS URLs
→ Check if SSL certificate is installed on production

### "Vietnamese text shows as ???"
→ Database uses UTF8MB4 (correct encoding included)
→ This shouldn't happen with the prepared file

### "Import file too large"
→ File is 1.44 MB (should work with any hosting)
→ If error: use SSH method from PRODUCTION_READY.md

---

## 📞 Support

If you encounter issues:

1. **Read first:** `PRODUCTION_READY.md` section "⚠️ CRITICAL: After Import"
2. **Check:** `DOMAIN_CHANGE_GUIDE.md` for domain-specific issues
3. **Full guide:** `DATABASE_IMPORT_GUIDE.md` has troubleshooting section
4. **Verify:** Use `IMPORT_CHECKLIST.md` to verify all steps

---

## 📅 Package Information

- **Created:** 2026-12-10 21:36:22 UTC
- **Database Size:** 1.44 MB
- **Tables:** 100+
- **Products:** 50+
- **Categories:** 10+
- **Language:** Vietnamese ✅
- **Encoding:** UTF-8MB4 ✅
- **Domain Prepared:** emsundecor.com ✅
- **Status:** Ready for Production ✅

---

## 🎉 You're Ready!

**Next Step:** 
1. Open `PRODUCTION_READY.md`
2. Follow the import steps
3. Done! 🚀

**Everything is prepared and ready for production deployment!**

---

*Created with Copilot AI*  
*Last Updated: 2026-12-10*  
*For support, contact your hosting provider*
