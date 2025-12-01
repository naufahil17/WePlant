# 📁 Test Images untuk Auto Scan Simulation

## 📋 PENJELASAN

Folder ini berisi gambar test untuk simulasi auto scan detection. Saat auto scan berjalan, sistem akan menggunakan gambar dari folder ini untuk melakukan ML detection (simulasi).

---

## 🎯 CARA KERJA

**Saat Auto Scan:**
1. Drone terbang dalam pola grid
2. Setiap ~10 detik, sistem akan:
   - **Ambil random image** dari folder ini
   - Kirim ke FastAPI untuk ML detection
   - Simpan hasil detection ke database

**Jika folder kosong:**
- Detection akan di-skip
- Tidak ada error, hanya tidak ada detection hasil

---

## 📸 CARA MENAMBAH GAMBAR TEST

### **1. Siapkan Gambar**

Siapkan gambar daun kelapa sawit dengan bercak penyakit:
- Format: JPG, JPEG, PNG
- Rekomendasi: Gambar daun dengan bercak yang jelas terlihat

### **2. Copy Gambar ke Folder Ini**

```bash
# Copy gambar ke folder test_images
cp path/to/gambar/daun.jpg Dataset/test_images/

# Atau gunakan Windows Explorer:
# Drag & drop gambar ke folder Dataset/test_images/
```

### **3. Nama File**

Nama file bisa bebas, misalnya:
- `daun_bercak_1.jpg`
- `test_image_1.jpg`
- `leaf_spot_sample.png`

**Penting**: Pastikan extension file adalah `.jpg`, `.jpeg`, atau `.png`

---

## ✅ VERIFIKASI

Setelah menambah gambar, verifikasi:

```bash
# List files di folder
dir Dataset\test_images

# Harus muncul gambar yang sudah ditambahkan
```

Atau cek di code:

```php
$testImagesPath = base_path('Dataset/test_images');
$testImages = glob($testImagesPath . '/*.{jpg,jpeg,png}', GLOB_BRACE);
echo "Total test images: " . count($testImages);
```

---

## 📝 CATATAN

### **Untuk Production:**

Di production, folder ini **TIDAK diperlukan** karena:
- Akan menggunakan **real drone camera**
- Image capture langsung dari kamera drone
- Tidak perlu simulasi dengan test images

### **Untuk Development/Testing:**

Folder ini **diperlukan** untuk:
- Testing auto scan functionality
- Testing ML detection integration
- Development tanpa drone hardware

---

## 🚀 SETELAH MENAMBAH GAMBAR

1. **Restart Laravel** (jika perlu)
2. **Start Auto Scan** dari dashboard
3. **Cek hasil** - sekarang detection akan menggunakan gambar dari folder ini

---

**Pastikan folder ini berisi gambar test untuk auto scan berfungsi dengan baik!** 📸✨


