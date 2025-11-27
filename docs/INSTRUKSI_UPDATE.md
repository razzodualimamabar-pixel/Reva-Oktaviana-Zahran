# Instruksi Update Sistem Komentar

## Perubahan yang Dilakukan:

### 1. ✅ Mengizinkan Komentar Tanpa Login
- Anggota/guru sekarang bisa berkomentar tanpa harus login
- Form komentar tersedia langsung di halaman artikel
- Hanya perlu mengisi nama dan komentar (email opsional)

### 2. ✅ Memperbaiki Tombol Kembali
- Tombol "Kembali ke Daftar Artikel" sekarang mengarah ke `public_home.php`
- Navigasi yang lebih konsisten

## Langkah-langkah Setup:

### 1. Jalankan XAMPP
```bash
# Pastikan Apache dan MySQL berjalan
```

### 2. Update Database
Jalankan file SQL berikut di phpMyAdmin atau MySQL:
```sql
-- File: update_comments_structure.sql
```

### 3. Test Fitur
1. Buka: `http://localhost/revaujikom/read.php?id=6`
2. Coba tambah komentar tanpa login
3. Pastikan tombol "Kembali" berfungsi dengan benar

## File yang Dimodifikasi:

1. **read.php** - Halaman baca artikel dengan form komentar
2. **comment_handler.php** - Handler untuk memproses komentar
3. **update_comments_structure.sql** - Script update database

## Fitur Baru:

- ✅ Komentar tanpa login (nama + email opsional + komentar)
- ✅ Tampilan komentar yang sudah ada
- ✅ Tombol kembali yang benar
- ✅ Validasi form komentar
- ✅ Pesan error yang informatif

## Cara Menggunakan:

1. Pengunjung buka artikel di `read.php?id=X`
2. Scroll ke bawah ke bagian komentar
3. Isi nama dan komentar (email opsional)
4. Klik "Kirim Komentar"
5. Komentar langsung muncul di daftar
6. Klik "Kembali ke Daftar Artikel" untuk kembali ke halaman utama