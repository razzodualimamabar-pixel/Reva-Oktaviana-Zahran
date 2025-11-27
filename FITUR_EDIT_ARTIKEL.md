# Fitur Edit Artikel Siswa

## ✅ Fitur yang Ditambahkan:

### **1. Edit Artikel Lengkap**
- **Edit judul** artikel
- **Edit konten** artikel  
- **Ganti kategori** artikel
- **Upload/ganti gambar** artikel
- **Simpan sebagai draft** atau **kirim untuk review**

### **2. Kontrol Akses**
- Hanya **pemilik artikel** yang bisa edit
- Hanya artikel dengan status **draft** dan **pending** yang bisa diedit
- Artikel **published** tidak bisa diedit (sudah final)

### **3. Upload Gambar dalam Edit**
- **Preview gambar saat ini** jika ada
- **Upload gambar baru** dari komputer
- **Edit URL gambar** jika menggunakan link
- **Preview real-time** gambar baru

## 🛠️ File yang Dibuat/Dimodifikasi:

### **1. `siswa_edit.php` (Baru)**
- Form edit artikel dengan semua field
- Upload gambar dengan preview
- Validasi kepemilikan artikel
- Kontrol status artikel

### **2. `siswa_articles.php` (Dimodifikasi)**
- Tombol **Edit** untuk artikel draft/pending
- Pesan error dan sukses
- Kontrol akses berdasarkan status

## 🔒 Keamanan dan Validasi:

### **Kontrol Akses:**
```php
// Cek kepemilikan artikel
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ? AND author = ?");
$stmt->execute([$id, $_SESSION['username']]);

// Cek status artikel
if ($article['status'] == 'published') {
    header('Location: siswa_articles.php?error=published');
    exit;
}
```

### **Validasi Status:**
- ✅ **Draft** - Bisa diedit dan dihapus
- ✅ **Pending** - Bisa diedit (akan kembali ke pending)
- ❌ **Published** - Tidak bisa diedit (sudah final)

## 📊 Status Artikel dan Aksi:

| Status | Edit | Hapus | Submit | Keterangan |
|--------|------|-------|--------|------------|
| **Draft** | ✅ | ✅ | ✅ | Bisa semua aksi |
| **Pending** | ✅ | ❌ | ❌ | Hanya bisa edit |
| **Published** | ❌ | ❌ | ❌ | Tidak bisa diubah |

## 🎯 Cara Menggunakan:

### **Edit Artikel:**
1. Buka **Artikel Saya** di sidebar
2. Klik tombol **Edit** pada artikel (hanya muncul untuk draft/pending)
3. Edit judul, kategori, gambar, atau konten
4. Klik **Simpan & Kirim Review** atau **Simpan Draft**

### **Ganti Gambar:**
1. Di form edit, lihat gambar saat ini (jika ada)
2. Klik **Ganti Gambar** untuk upload file baru
3. Atau edit URL gambar di field bawahnya
4. Preview akan muncul untuk gambar baru

### **Pesan Error:**
- **Artikel tidak ditemukan** - Artikel bukan milik user
- **Artikel sudah dipublikasi** - Tidak bisa diedit lagi
- **Berhasil disimpan** - Konfirmasi perubahan tersimpan

## 🔄 Alur Edit Artikel:

```
Siswa → Artikel Saya → Edit → Form Edit → Simpan
                                    ↓
                            Draft / Pending
```

## 💡 Fitur Tambahan:

### **Preview Gambar:**
- Gambar saat ini ditampilkan
- Preview gambar baru sebelum save
- Bisa ganti dengan upload atau URL

### **Flexible Save:**
- **Simpan Draft** - Tetap sebagai draft
- **Simpan & Kirim Review** - Ubah status ke pending

### **User Experience:**
- Form pre-filled dengan data artikel
- Validasi client-side dan server-side
- Pesan feedback yang jelas
- Navigation breadcrumb

## 🎨 UI/UX Improvements:

- **Consistent design** dengan template dashboard
- **Icon yang jelas** untuk setiap aksi
- **Color coding** untuk status artikel
- **Responsive layout** untuk semua device
- **Loading states** dan feedback

## 🚀 Manfaat:

1. **Flexibility** - Siswa bisa perbaiki artikel sebelum publish
2. **Quality Control** - Bisa edit setelah feedback guru
3. **User Friendly** - Interface yang mudah digunakan
4. **Security** - Hanya pemilik yang bisa edit
5. **Status Aware** - Kontrol berdasarkan status artikel

Sekarang siswa bisa mengedit artikel mereka dengan mudah, termasuk mengganti foto dan memperbaiki konten!