# 🌐 Hướng Dẫn Thay Đổi Domain Sau Import

## ⚠️ Quan Trọng: Thay Đổi Domain

Khi import database từ development lên production, **domain trong database vẫn là `localhost`**. Bạn cần thay đổi nó thành `emsundecor.com`.

---

## 🚀 Phương Pháp 1: Dùng File SQL Đã Chuẩn Bị (KHUYÊN DÙNG)

Thay vì dùng file gốc `emsundecor_production_2026-12-10_21-36-21.sql`, hãy dùng:

**📄 `emsundecor_production_emsundecor.com.sql`**

✅ File này đã có tất cả `localhost` được thay thế thành `emsundecor.com`  
✅ Import trực tiếp mà không cần thêm bước nào khác

---

## 🔧 Phương Pháp 2: Thay Đổi Sau Import (Nếu dùng file gốc)

### Bước 1: Import file gốc
Nếu bạn import file gốc `emsundecor_production_2026-12-10_21-36-21.sql`, sau đó làm theo bước dưới.

### Bước 2: Dùng Lệnh SQL

Truy cập phpMyAdmin hoặc SSH, chạy các câu lệnh sau:

```sql
UPDATE wp_options 
SET option_value = 'https://emsundecor.com' 
WHERE option_name IN ('siteurl', 'home');

UPDATE wp_postmeta 
SET meta_value = REPLACE(meta_value, 'localhost', 'emsundecor.com');

UPDATE wp_posts 
SET post_content = REPLACE(post_content, 'localhost', 'emsundecor.com'),
    guid = REPLACE(guid, 'localhost', 'emsundecor.com');

UPDATE wp_links 
SET link_url = REPLACE(link_url, 'localhost', 'emsundecor.com');

UPDATE wp_termmeta 
SET meta_value = REPLACE(meta_value, 'localhost', 'emsundecor.com');
```

### Bước 3: Xóa Cache

Dùng WP CLI hoặc plugin:
```bash
wp cache flush
wp object-cache flush
wp transient delete-all
```

---

## ✅ Cách Dùng File Đã Chuẩn Bị

### Nếu dùng phpMyAdmin:

1. **Tạo database mới** trên hosting
2. **Import file:** `emsundecor_production_emsundecor.com.sql`
3. **Cập nhật wp-config.php** với database credentials mới
4. **Xóa cache** của server/CDN
5. **Test website:** Kiểm tra tất cả liên kết

### Nếu dùng SSH:

```bash
# Tạo database
mysql -u user -p -e "CREATE DATABASE IF NOT EXISTS jsglguudhosting_emsundecor DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci;"

# Import file có domain đã chuẩn bị
mysql -u user -p jsglguudhosting_emsundecor < emsundecor_production_emsundecor.com.sql

# Flush cache (nếu có)
wp cache flush --allow-root
```

---

## 🔍 Kiểm Tra Sau Import

### 1. Kiểm tra trong phpMyAdmin

```sql
SELECT option_value 
FROM wp_options 
WHERE option_name IN ('siteurl', 'home');
```

✅ Kết quả phải là: `https://emsundecor.com`

### 2. Kiểm tra trong Browser

```
Truy cập: https://emsundecor.com
Tất cả URL trong trang phải là: emsundecor.com
Không được có: localhost
```

### 3. Kiểm tra CSS/JS URLs

Mở Developer Tools (F12) → Network tab  
✅ Tất cả file phải load từ: `https://emsundecor.com`  
❌ Không được có lỗi: 404 or mixed content

---

## 🆚 So Sánh 2 File

| Tiêu chí | File Gốc | File Chuẩn Bị |
|---------|---------|--------------|
| Tên | `emsundecor_production_2026-12-10_21-36-21.sql` | `emsundecor_production_emsundecor.com.sql` |
| Domain trong DB | `localhost` | `emsundecor.com` |
| Cần thay đổi sau | ✅ Có | ❌ Không |
| Import time | Nhanh hơn | Nhanh hơn |
| Khuyên dùng | ❌ Nếu bạn chỉ có SSH | ✅ **Tất cả trường hợp** |

---

## ⚡ Tóm Tắt

**🎯 Phương pháp nhanh nhất (1-2 phút):**

1. Import file: `emsundecor_production_emsundecor.com.sql`
2. Cập nhật wp-config.php
3. Thử truy cập website
4. Done! ✅

**❌ Tránh làm:**
- Dùng file gốc + quên thay đổi domain
- Chỉ thay đổi trong WordPress Settings (sẽ có "mixed content" errors)
- Quên xóa WordPress cache

---

## 📞 Nếu Có Lỗi

| Lỗi | Giải Pháp |
|-----|----------|
| Trang trắng (500 error) | Kiểm tra wp-config.php, file permissions |
| Mixed content warning | Clear cache, check all URLs in database |
| Localhost vẫn xuất hiện | Chạy lệnh UPDATE sql ở trên |
| CSS/JS không load | Clear browser cache (Ctrl+Shift+Delete) |
| Login không được | Kiểm tra database, chạy: `wp user list --allow-root` |

---

**✅ Bạn đã sẵn sàng để deploy!**

Dùng file `emsundecor_production_emsundecor.com.sql` và làm theo bước 1-3, mission accomplished! 🚀
