# Perbaikan Upload Gambar - Hanya File Lokal

## 🎯 Tujuan Perbaikan

Memastikan siswa **HANYA** bisa upload gambar dari komputer mereka sendiri, **TIDAK** bisa menggunakan URL gambar dari internet. Hal ini untuk:

1. **Stabilitas gambar** - Gambar tidak akan hilang atau berubah
2. **Kontrol konten** - Semua gambar tersimpan di server sekolah
3. **Keamanan** - Mencegah gambar dari sumber tidak terpercaya
4. **Konsistensi** - Semua gambar memiliki format dan kualitas yang terkontrol

## ✅ Perubahan yang Dilakukan

### **1. File `siswa_create.php`**
- ❌ **Dihapus**: Input field URL gambar
- ❌ **Dihapus**: Logika untuk menggunakan URL gambar
- ✅ **Ditambah**: UI yang lebih jelas untuk upload file
- ✅ **Ditambah**: Dukungan format WEBP
- ✅ **Diperbaiki**: Pesan error dan validasi

### **2. File `siswa_edit.php`**
- ❌ **Dihapus**: Input field URL gambar
- ❌ **Dihapus**: Logika untuk edit URL gambar
- ✅ **Ditambah**: Auto-delete gambar lama saat upload baru
- ✅ **Ditambah**: Preview gambar saat ini yang lebih baik
- ✅ **Diperbaiki**: UI yang konsisten dengan create

### **3. File `cleanup_unused_images.php` (Baru)**
- ✅ **Dibuat**: Script untuk membersihkan gambar tidak terpakai
- ✅ **Fitur**: Deteksi otomatis file yang tidak digunakan
- ✅ **Fitur**: Opsi hapus file dengan konfirmasi
- ✅ **Fitur**: Perhitungan ukuran file

## 🔧 Fitur Upload Gambar Baru

### **Upload Process:**
```
Siswa → Pilih File → Preview → Upload → Validasi → Simpan
```

### **Validasi File:**
- ✅ Format: JPG, JPEG, PNG, GIF, WEBP
- ✅ Ukuran: Sesuai setting server
- ✅ Keamanan: Hanya file gambar yang diterima
- ✅ Nama file: Auto-generate dengan uniqid()

### **Penyimpanan:**
- 📁 Lokasi: `/uploads/`
- 🔒 Keamanan: .htaccess mencegah eksekusi PHP
- 🏷️ Nama: `uniqid().extension` (contoh: `64f8a1b2c3d4e.jpg`)

## 🎨 Perbaikan UI/UX

### **Form Upload Baru:**
- 🎯 **Drag & Drop Area**: Area upload yang jelas
- 👁️ **Preview**: Gambar preview sebelum upload
- 📝 **Instruksi**: Panduan yang jelas untuk user
- ✨ **Visual**: Icon dan styling yang menarik

### **Edit Artikel:**
- 🖼️ **Current Image**: Tampilan gambar saat ini
- 🔄 **Replace**: Tombol ganti gambar yang jelas
- 🗑️ **Auto Cleanup**: Hapus gambar lama otomatis

## 🛡️ Keamanan

### **File Validation:**
```php
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));

if (in_array($file_extension, $allowed_extensions)) {
    // Process upload
}
```

### **Secure Storage:**
- 📁 Folder `uploads/` dengan .htaccess
- 🚫 Blokir eksekusi PHP di folder uploads
- 🔐 Hanya file gambar yang diizinkan

## 📊 Manfaat Perbaikan

### **Untuk Siswa:**
- ✅ **Mudah**: Cukup pilih file dari komputer
- ✅ **Aman**: Tidak perlu cari URL gambar di internet
- ✅ **Cepat**: Upload langsung tanpa copy-paste URL

### **Untuk Sekolah:**
- ✅ **Kontrol**: Semua gambar tersimpan di server sekolah
- ✅ **Stabil**: Gambar tidak akan hilang atau berubah
- ✅ **Hemat**: Tidak bergantung bandwidth eksternal

### **Untuk Admin:**
- ✅ **Maintenance**: Script cleanup untuk file tidak terpakai
- ✅ **Monitoring**: Semua file terpusat di satu folder
- ✅ **Backup**: Mudah backup semua gambar

## 🚀 Cara Menggunakan

### **Untuk Siswa:**
1. Buka **Tulis Artikel** atau **Edit Artikel**
2. Klik **"Pilih Gambar dari Komputer"**
3. Pilih file gambar dari komputer
4. Lihat preview gambar
5. Klik **Simpan** atau **Kirim Review**

### **Untuk Admin:**
1. Jalankan `cleanup_unused_images.php` secara berkala
2. Review file yang tidak terpakai
3. Hapus file jika diperlukan untuk menghemat ruang

## 📝 Format File yang Didukung

| Format | Extension | Keterangan |
|--------|-----------|------------|
| JPEG | .jpg, .jpeg | Format paling umum |
| PNG | .png | Mendukung transparansi |
| GIF | .gif | Mendukung animasi |
| WebP | .webp | Format modern, ukuran kecil |

## 🔄 Migrasi Data Lama

Artikel yang sudah ada dengan URL gambar akan tetap berfungsi, tetapi:
- ✅ **Edit artikel**: Harus upload gambar baru dari komputer
- ✅ **Artikel baru**: Hanya bisa upload dari komputer
- ⚠️ **URL lama**: Masih ditampilkan tapi tidak bisa diedit

## 🎯 Hasil Akhir

Sekarang sistem upload gambar:
- ✅ **100% File Upload**: Tidak ada opsi URL
- ✅ **Stabil**: Gambar tidak akan berubah atau hilang
- ✅ **Aman**: Semua file terkontrol di server
- ✅ **User Friendly**: Interface yang mudah digunakan
- ✅ **Maintainable**: Script cleanup untuk maintenance

**Gambar di halaman beranda (public_home.php) sekarang akan selalu stabil dan tidak berubah-ubah!** 🎉