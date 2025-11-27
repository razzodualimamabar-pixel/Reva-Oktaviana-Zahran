# Fitur Upload Gambar Artikel

## ✅ Fitur yang Ditambahkan:

### **1. Upload Gambar dari Komputer**
- **Drag & drop area** dengan preview gambar
- **File validation** - Hanya JPG, JPEG, PNG, GIF
- **Unique filename** - Mencegah konflik nama file
- **Preview real-time** - Lihat gambar sebelum upload

### **2. Dual Input Method**
- **Upload file** dari komputer
- **URL gambar** dari internet
- User bisa pilih salah satu atau keduanya

### **3. Keamanan Upload**
- **Folder uploads** dengan .htaccess protection
- **File extension validation** 
- **Unique filename** dengan uniqid()
- **Blokir eksekusi PHP** di folder uploads

## 🛠️ Implementasi:

### **File yang Dimodifikasi:**
1. **`siswa_create.php`** - Form upload dengan preview
2. **`add_default_images.php`** - Script tambah gambar default
3. **`uploads/.htaccess`** - Keamanan folder uploads

### **Upload Handler:**
```php
// Handle file upload
if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
    $upload_dir = 'uploads/';
    $file_extension = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (in_array($file_extension, $allowed_extensions)) {
        $new_filename = uniqid() . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;
        
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_path)) {
            $image_path = $upload_path;
        }
    }
}
```

### **Preview JavaScript:**
```javascript
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" style="max-width: 200px; max-height: 200px; border-radius: 8px; object-fit: cover;">';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
```

## 📁 Struktur Folder:

```
/revaujikom/
├── uploads/                 # Folder upload gambar
│   ├── .htaccess           # Keamanan folder
│   └── [uploaded_files]    # File gambar yang diupload
├── siswa_create.php        # Form dengan upload
└── add_default_images.php  # Script gambar default
```

## 🎯 Cara Menggunakan:

### **Upload Gambar Baru:**
1. Buka **Tulis Artikel** di siswa panel
2. Klik **Upload Gambar** di form
3. Pilih file gambar dari komputer
4. Preview akan muncul otomatis
5. Atau masukkan URL gambar di field bawahnya

### **Tambah Gambar ke Artikel Lama:**
1. Jalankan: `http://localhost/revaujikom/add_default_images.php`
2. Script akan menambahkan gambar default berdasarkan kategori
3. Artikel lama akan punya gambar sesuai kategorinya

## 🔒 Keamanan:

### **File Validation:**
- Hanya file JPG, JPEG, PNG, GIF yang diizinkan
- File PHP diblokir eksekusi di folder uploads
- Nama file di-generate unique dengan uniqid()

### **Folder Protection:**
```apache
# .htaccess di folder uploads
<FilesMatch "\.php$">
    Order Deny,Allow
    Deny from all
</FilesMatch>
```

## 📊 Gambar Default per Kategori:

- **Prestasi** → Gambar trophy/achievement
- **Kegiatan** → Gambar aktivitas sekolah  
- **Informasi** → Gambar informasi/announcement
- **Opini** → Gambar diskusi/pemikiran
- **Default** → Gambar umum artikel

## 🎨 UI Improvements:

- **Drag & drop area** dengan border dashed
- **Upload button** dengan icon
- **Preview gambar** real-time
- **Dual input** (file + URL)
- **Progress feedback** saat upload

## 🚀 Manfaat:

1. **User Experience** - Upload gambar jadi mudah
2. **Visual Appeal** - Artikel lebih menarik dengan gambar
3. **Flexibility** - Bisa upload file atau pakai URL
4. **Security** - Upload aman dengan validasi
5. **Backward Compatibility** - Artikel lama tetap punya gambar

Sekarang siswa bisa upload gambar dengan mudah dan semua artikel punya gambar yang menarik!