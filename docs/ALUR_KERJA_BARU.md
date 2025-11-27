# Alur Kerja Baru E-Mading

## 🔄 Alur Publikasi Artikel:

### **1. Siswa Menulis Artikel**
- Siswa login ke `siswa_panel.php`
- Klik "Tulis Artikel" → `siswa_create.php`
- Isi form artikel dan klik "Kirim untuk Review"
- Status artikel: `pending` (menunggu verifikasi guru)

### **2. Guru Memverifikasi Artikel**
- Guru login ke `guru_panel.php`
- Melihat daftar artikel siswa dengan status `pending`
- Guru dapat:
  - **Verifikasi** → Status berubah ke `verified`
  - **Tolak** → Status kembali ke `draft`

### **3. Admin Mempublikasi Artikel**
- Admin login ke `admin_panel.php`
- Melihat artikel dengan status `verified` (sudah diverifikasi guru)
- Admin dapat:
  - **Publikasikan** → Status berubah ke `published` (muncul di publik)
  - **Tolak** → Status kembali ke `draft`

## 👥 Peran dan Tanggung Jawab:

### **👨🎓 Siswa:**
- ✅ Menulis artikel
- ✅ Menyimpan draft
- ✅ Mengirim artikel untuk review
- ✅ Melihat status artikel mereka

### **👨🏫 Guru:**
- ✅ Memverifikasi artikel siswa
- ✅ Menolak artikel yang perlu perbaikan
- ❌ ~~Tidak membuat artikel~~ (dihapus)

### **👨💼 Admin:**
- ✅ Mempublikasi artikel yang sudah diverifikasi
- ✅ Mengelola user dan kategori
- ✅ Melihat laporan sistem
- ✅ Menolak artikel jika diperlukan

## 📊 Status Artikel:

1. **`draft`** - Artikel disimpan siswa, belum dikirim
2. **`pending`** - Artikel dikirim siswa, menunggu verifikasi guru
3. **`verified`** - Artikel diverifikasi guru, menunggu publikasi admin
4. **`published`** - Artikel dipublikasi admin, muncul di halaman publik

## 🔧 Perubahan yang Dilakukan:

### **File yang Diubah:**

1. **`guru_panel.php`** - Fokus pada verifikasi artikel siswa
2. **`admin_panel.php`** - Fokus pada publikasi artikel yang sudah diverifikasi
3. **`siswa_create.php`** - Pesan yang lebih jelas tentang alur verifikasi
4. **`guru_create.php`** - Redirect karena guru tidak perlu membuat artikel

### **Alur Lama vs Baru:**

**❌ Alur Lama:**
```
Siswa → Artikel → Langsung Published
Guru → Buat Artikel Sendiri
Admin → Kelola Semua
```

**✅ Alur Baru:**
```
Siswa → Artikel (pending) → Guru (verifikasi) → Admin (publikasi) → Published
```

## 🎯 Manfaat Alur Baru:

### **1. Kontrol Kualitas Berlapis**
- Guru memverifikasi konten dan kualitas
- Admin memastikan artikel layak dipublikasi

### **2. Pembagian Tugas yang Jelas**
- Siswa: Penulis konten
- Guru: Quality control
- Admin: Publisher dan system manager

### **3. Proses yang Terstruktur**
- Setiap artikel melalui tahap verifikasi
- Tidak ada artikel yang langsung published
- Tracking status yang jelas

## 📱 Cara Menggunakan:

### **Untuk Siswa:**
1. Login → `siswa_panel.php`
2. Tulis Artikel → `siswa_create.php`
3. Kirim untuk Review
4. Tunggu verifikasi guru
5. Lihat status di "Artikel Saya"

### **Untuk Guru:**
1. Login → `guru_panel.php`
2. Lihat artikel siswa yang pending
3. Baca dan verifikasi artikel
4. Klik "Verifikasi" atau "Tolak"

### **Untuk Admin:**
1. Login → `admin_panel.php`
2. Lihat artikel yang sudah diverifikasi guru
3. Preview artikel
4. Klik "Publikasikan" untuk publish

Sekarang sistem memiliki alur kerja yang lebih profesional dan terstruktur!