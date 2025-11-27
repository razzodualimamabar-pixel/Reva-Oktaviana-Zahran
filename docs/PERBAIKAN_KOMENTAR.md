# Perbaikan Sistem Komentar

## 🔧 Langkah-langkah Perbaikan:

### 1. **Jalankan XAMPP**
Pastikan Apache dan MySQL sudah berjalan di XAMPP Control Panel.

### 2. **Test Database**
Buka: `http://localhost/revaujikom/test_db.php`
- Cek apakah koneksi database berhasil
- Lihat struktur tabel comments

### 3. **Perbaiki Tabel Comments (jika perlu)**
Jika tabel comments bermasalah, buka: `http://localhost/revaujikom/fix_comments.php`
- Script ini akan membuat/memperbaiki tabel comments
- Struktur yang benar: id, article_id, name, email, comment, created_at

### 4. **Test Komentar**
Buka: `http://localhost/revaujikom/read.php?id=6`
- Coba isi form komentar
- Pastikan nama dan komentar diisi
- Klik "Kirim Komentar"

## ✅ Perbaikan yang Telah Dilakukan:

### **1. Comment Handler yang Lebih Robust**
- Validasi artikel exists sebelum insert
- Error handling yang lebih detail
- Logging error untuk debugging
- Pesan sukses dan error yang spesifik

### **2. Pesan Error yang Informatif**
- `empty_fields`: Nama dan komentar harus diisi
- `database_error`: Kesalahan database
- `insert_failed`: Gagal menyimpan komentar
- `article_not_found`: Artikel tidak ditemukan
- Pesan sukses: "Komentar berhasil ditambahkan!"

### **3. Struktur Tabel Comments yang Benar**
```sql
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE
);
```

## 🐛 Kemungkinan Penyebab Error:

### **1. Tabel Comments Tidak Ada**
- Solusi: Jalankan `fix_comments.php`

### **2. Struktur Tabel Salah**
- Tabel lama mungkin masih menggunakan `user_id`
- Solusi: Script akan otomatis memperbaiki struktur

### **3. Database Tidak Berjalan**
- Pastikan MySQL di XAMPP aktif
- Cek koneksi di `test_db.php`

### **4. Artikel ID Tidak Valid**
- Pastikan artikel dengan ID tersebut ada
- Handler sekarang akan cek artikel exists

## 📁 File yang Diperbaiki:

1. **comment_handler.php** - Error handling yang lebih baik
2. **read.php** - Pesan error/sukses yang detail
3. **fix_comments.php** - Script perbaikan tabel
4. **test_db.php** - Script test database

## 🎯 Cara Test:

1. **Buka test_db.php** - Pastikan database OK
2. **Jalankan fix_comments.php** - Perbaiki tabel jika perlu
3. **Buka read.php?id=6** - Test form komentar
4. **Isi nama dan komentar** - Submit form
5. **Lihat hasilnya** - Komentar harus muncul

Jika masih error, cek pesan error yang muncul untuk diagnosis lebih lanjut!