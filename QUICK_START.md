# 🚀 Panduan Cepat Mulai - Sistem Informasi Gudang

## Langkah-langkah untuk Menjalankan Aplikasi

### 1️⃣ Start XAMPP
- Buka XAMPP Control Panel
- Klik **Start** pada **Apache**
- Klik **Start** pada **MySQL**
- Tunggu sampai keduanya berwarna hijau

### 2️⃣ Import Database
**Opsi A: Via phpMyAdmin (Recommended)**
1. Buka browser, akses: `http://localhost/phpmyadmin`
2. Klik tab **"Import"** di menu atas
3. Klik **"Choose File"**
4. Pilih file: `gudang-app/database/schema.sql`
5. Klik **"Go"** atau **"Kirim"** di bawah
6. Tunggu sampai selesai, akan muncul pesan sukses

**Opsi B: Via Command Line**
```bash
cd /path/to/gudang-app/database
mysql -u root < schema.sql
```

### 3️⃣ Akses Aplikasi
Buka browser dan akses URL:
```
http://localhost/gudang-app/views/auth/login.php
```

### 4️⃣ Login
Gunakan salah satu akun berikut:

**Admin Gudang:**
- Email: `admin@gudang.com`
- Password: `admin123`

**Karyawan:**
- Email: `karyawan@gudang.com`
- Password: `karyawan123`

**Owner:**
- Email: `owner@gudang.com`
- Password: `owner123`

---

## ✅ Checklist Setelah Login

### Jika Login sebagai Admin:
- [ ] Klik menu "Barang" untuk melihat daftar barang
- [ ] Klik "Tambah Barang" untuk menambah barang baru
- [ ] Klik "Stok Masuk" untuk menambah stok masuk
- [ ] Klik "Stok Keluar" untuk menambah stok keluar
- [ ] Klik "Permintaan" untuk approve/reject permintaan
- [ ] Klik "Laporan" untuk melihat laporan

### Jika Login sebagai Karyawan:
- [ ] Klik "Stok Barang" untuk melihat stok
- [ ] Klik "Permintaan Saya"
- [ ] Klik "Buat Permintaan Baru" untuk request barang

### Jika Login sebagai Owner:
- [ ] Lihat dashboard untuk ringkasan
- [ ] Klik "Laporan Stok" untuk laporan stok
- [ ] Klik "Laporan Transaksi" untuk laporan transaksi

---

## 🎯 Fitur yang Sudah Tersedia

✅ Login multi-role (Admin, Karyawan, Owner)
✅ CRUD Barang (Tambah, Edit, Hapus)
✅ Stok Masuk (otomatis tambah stok)
✅ Stok Keluar (otomatis kurang stok)
✅ Permintaan Barang (dengan approve/reject)
✅ Dashboard berbeda per role
✅ Laporan stok dan transaksi
✅ Role-based access control
✅ Flash messages
✅ Responsive design

---

## 📝 Catatan Penting

### Jika Error "Database connection failed":
1. Pastikan MySQL sudah running di XAMPP
2. Cek apakah database `gudang_barang` sudah dibuat
3. Cek file `config/database.php` untuk konfigurasi

### Jika Halaman Blank:
1. Edit file `index.php`
2. Ubah `APP_ENV` menjadi `'development'`
3. Refresh halaman, error akan muncul

### Jika CSS/JS Tidak Load:
1. Buka file `config/database.php`
2. Pastikan `APP_URL` sesuai dengan lokasi folder
3. Default: `http://localhost/gudang-app`

---

## 🔄 Reset Database (Jika Ingin Mulai Ulang)

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Klik database `gudang_barang`
3. Klik tab "Operations"
4. Scroll ke bawah, klik "Drop the database"
5. Ulangi langkah import database dari awal

---

## 📞 Bantuan

Jika ada masalah, cek file `README.md` untuk dokumentasi lengkap.

**Selamat Menggunakan! 🎉**