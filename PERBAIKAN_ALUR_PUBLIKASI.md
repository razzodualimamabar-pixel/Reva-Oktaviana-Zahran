# Perbaikan Alur Publikasi Artikel

## ❌ Masalah yang Ditemukan:

### **Alur Publikasi yang Salah:**
Di `guru_moderate.php`, tombol "Setujui" langsung mengubah status artikel ke `published`, padahal seharusnya hanya ke `verified` dan menunggu admin untuk mempublikasikan.

```php
// SALAH - Langsung publish
$stmt = $pdo->prepare("UPDATE articles SET status = 'published' WHERE id = ?");
```

## ✅ Perbaikan yang Dilakukan:

### **Alur Publikasi yang Benar:**
```
Siswa → pending → Guru (verified) → Admin (published)
```

### **Perubahan di `guru_moderate.php`:**
```php
// BENAR - Hanya verifikasi
if (isset($_POST['verify_article'])) {
    $stmt = $pdo->prepare("UPDATE articles SET status = 'verified' WHERE id = ?");
    $stmt->execute([$_POST['article_id']]);
}
```

## 📊 Status Artikel yang Benar:

| Tahap | Status | Keterangan | Aksi Selanjutnya |
|-------|--------|------------|------------------|
| 1 | `draft` | Disimpan siswa | Edit/Submit |
| 2 | `pending` | Dikirim siswa | Verifikasi guru |
| 3 | `verified` | Diverifikasi guru | Publikasi admin |
| 4 | `published` | Dipublikasi admin | Muncul di publik |

## 🔄 Alur Publikasi yang Diperbaiki:

### **1. Siswa Menulis Artikel**
- Status: `draft` (jika simpan draft)
- Status: `pending` (jika kirim review)

### **2. Guru Verifikasi Artikel**
- Melihat artikel dengan status `pending`
- Klik **Verifikasi** → Status berubah ke `verified`
- Klik **Tolak** → Status kembali ke `draft`

### **3. Admin Publikasi Artikel**
- Melihat artikel dengan status `verified`
- Klik **Publikasikan** → Status berubah ke `published`
- Klik **Tolak** → Status kembali ke `draft`

## 🛠️ File yang Diperbaiki:

### **`guru_moderate.php`:**
- ✅ Tombol "Verifikasi" mengubah status ke `verified`
- ✅ Tombol "Tolak" mengubah status ke `draft`
- ✅ Tidak ada lagi publikasi otomatis

### **Konsistensi dengan File Lain:**
- `guru_panel.php` - Sudah benar (verified)
- `admin_panel.php` - Sudah benar (published)
- `siswa_create.php` - Sudah benar (pending)

## 🎯 Manfaat Perbaikan:

### **1. Kontrol Kualitas Berlapis**
- Guru memverifikasi konten dan kualitas
- Admin memastikan artikel layak dipublikasi
- Tidak ada artikel yang langsung published

### **2. Pembagian Tugas yang Jelas**
- **Siswa**: Menulis artikel
- **Guru**: Verifikasi kualitas konten
- **Admin**: Publikasi final dan manajemen sistem

### **3. Tracking Status yang Akurat**
- Dashboard menampilkan statistik yang benar
- Status artikel sesuai dengan tahap proses
- Tidak ada kebingungan tentang siapa yang bertanggung jawab

## 📱 Dashboard yang Terpengaruh:

### **Guru Panel:**
- **Menunggu Verifikasi**: Artikel dengan status `pending`
- **Sudah Diverifikasi**: Artikel dengan status `verified`
- **Dipublikasi**: Artikel dengan status `published`

### **Admin Panel:**
- **Menunggu Guru**: Artikel dengan status `pending`
- **Siap Publikasi**: Artikel dengan status `verified`
- **Dipublikasi**: Artikel dengan status `published`

## 🔧 Testing Alur:

### **Test Case 1: Siswa → Guru → Admin**
1. Siswa tulis artikel → Status: `pending`
2. Guru verifikasi → Status: `verified`
3. Admin publikasi → Status: `published`

### **Test Case 2: Penolakan di Guru**
1. Siswa tulis artikel → Status: `pending`
2. Guru tolak → Status: `draft`
3. Siswa edit dan kirim ulang → Status: `pending`

### **Test Case 3: Penolakan di Admin**
1. Artikel sudah `verified` oleh guru
2. Admin tolak → Status: `draft`
3. Siswa edit dan mulai dari awal

## 🎨 UI Consistency:

- **Tombol Guru**: "Verifikasi" (hijau) dan "Tolak" (merah)
- **Tombol Admin**: "Publikasikan" (biru) dan "Tolak" (merah)
- **Status Badge**: Warna konsisten di semua dashboard
- **Icon**: Sesuai dengan aksi (check, times, globe)

Sekarang alur publikasi sudah benar: Siswa → Guru (verifikasi) → Admin (publikasi)!