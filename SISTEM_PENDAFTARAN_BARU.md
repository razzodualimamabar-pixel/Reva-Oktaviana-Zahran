# Sistem Pendaftaran Baru

## Perubahan yang Dilakukan

### 1. Form Pendaftaran Disederhanakan
- **Sebelum**: Username, Email, Nama Lengkap, Role, Password, Konfirmasi Password
- **Sekarang**: Username, Email, Password, Konfirmasi Password saja
- Role dihapus dari form pendaftaran dan akan ditentukan oleh admin

### 2. Role "Pending" 
- User baru yang mendaftar akan mendapat role "pending"
- User dengan role pending TIDAK BISA LOGIN sama sekali
- Admin harus mengubah role dari "pending" ke "siswa" atau "guru" agar user bisa login
- Pesan error akan muncul jika user pending mencoba login

### 3. Alur Kerja Baru
1. **Pendaftaran**: User mengisi username, email, dan password (role otomatis "pending")
2. **Menunggu Persetujuan**: User TIDAK BISA LOGIN sampai admin menentukan role
3. **Admin Menentukan Role**: Admin mengubah role dari "pending" ke "siswa"/"guru"
4. **Login Pertama**: Setelah role ditentukan, user baru bisa login ke dashboard sesuai role

### 4. Fitur Admin yang Ditambahkan
- Melihat daftar user dengan role "pending"
- Mengubah role user dengan dropdown langsung di tabel
- Menambah kolom email di tabel user
- Validasi email unik saat pendaftaran

## File yang Dimodifikasi

1. **register.php** - Form pendaftaran disederhanakan
2. **auth_login.php** - Handling login untuk role pending
3. **public_home.php** - Pesan untuk user pending
4. **public_view.php** - Pesan untuk user pending
5. **admin_users.php** - Fitur kelola role user

## File Baru

1. **update_database_structure.php** - Script update database
2. **update_users_structure.sql** - SQL untuk update struktur

## Cara Menjalankan Update

1. Jalankan `update_database_structure.php` di browser untuk update database
2. Atau jalankan `update_users_structure.sql` di phpMyAdmin

## Testing

1. Daftar user baru di `register.php`
2. Coba login dengan user baru - akan muncul error "belum disetujui admin"
3. Login sebagai admin dan ubah role user di `admin_users.php`
4. Login kembali dengan user tersebut - sekarang bisa akses dashboard

## Keamanan

- Password menggunakan `password_hash()` untuk user baru
- Validasi email unik
- User pending tidak bisa login sama sekali
- Hanya admin yang bisa mengubah role user