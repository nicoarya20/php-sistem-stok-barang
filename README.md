# 🚀 Sistem Informasi Gudang

Sistem informasi berbasis web untuk mengelola stok barang dalam gudang dengan multi-role access.

## 📋 Fitur Utama

- ✅ **Sistem Login Multi-Role**: Admin Gudang, Karyawan, Owner
- ✅ **Manajemen Data Barang**: Tambah, edit, hapus barang
- ✅ **Manajemen Stok**: Stok masuk dan stok keluar
- ✅ **Sistem Permintaan**: Karyawan dapat meminta barang, admin approve/reject
- ✅ **Dashboard Berbeda per Role**
- ✅ **Laporan Stok & Transaksi**
- ✅ **Role-Based Access Control**

## 👥 Role dan Hak Akses

### 1. Admin Gudang
- ✅ Kelola data barang (CRUD)
- ✅ Input stok masuk & stok keluar
- ✅ Approve/reject permintaan barang
- ✅ Lihat semua laporan

### 2. Karyawan
- ✅ Lihat stok barang
- ✅ Buat permintaan barang
- ✅ Lihat status permintaan sendiri

### 3. Owner
- ✅ Lihat laporan stok barang
- ✅ Lihat laporan transaksi (stok masuk & keluar)
- ✅ View-only access

## 🗄️ Database Schema

### Tabel Users
- id, nama, email, password, role, created_at, updated_at

### Tabel Barang
- id, nama_barang, stok, satuan, created_at, updated_at

### Tabel Stok Masuk
- id, barang_id, jumlah, tanggal, keterangan, created_at

### Tabel Stok Keluar
- id, barang_id, jumlah, tanggal, keterangan, created_at

### Tabel Permintaan
- id, barang_id, user_id, jumlah, status, tanggal, keterangan, created_at, updated_at

## 🛠️ Teknologi

- **Backend**: PHP Native (MVC Pattern)
- **Database**: MySQL (via XAMPP)
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework CSS**: Bootstrap 5
- **Icons**: Bootstrap Icons
- **Charts**: Chart.js (ready for extension)

## 📦 Instalasi dan Setup

### Prerequisites
- XAMPP (Apache + MySQL)
- PHP 7.4 atau lebih tinggi
- Web browser modern

### Langkah Instalasi

#### 1. Clone/Copy Project
```bash
# Copy folder gudang-app ke htdocs XAMPP
# Biasanya di: C:/xampp/htdocs/ (Windows) atau /Applications/XAMPP/xamppfiles/htdocs/ (Mac)
```

#### 2. Setup Database

1. Start **Apache** dan **MySQL** di XAMPP Control Panel
2. Buka **phpMyAdmin**: http://localhost/phpmyadmin
3. Import database:
   - Klik tab "Import"
   - Pilih file: `database/schema.sql`
   - Klik "Go"

Database akan otomatis dibuat dengan:
- Database: `gudang_barang`
- 5 tabel
- Sample data + 3 user default

#### 3. Konfigurasi Database

Edit file `config/database.php` jika perlu mengubah kredensial database:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gudang_barang');
```

#### 4. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/gudang-app/views/auth/login.php
```

## 🔐 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin Gudang | admin@gudang.com | admin123 |
| Karyawan | karyawan@gudang.com | karyawan123 |
| Owner | owner@gudang.com | owner123 |

## 📁 Struktur Folder

```
gudang-app/
├── config/
│   └── database.php          # Konfigurasi database
├── core/
│   ├── Database.php          # Database connection class
│   └── Helper.php            # Helper functions
├── models/
│   ├── User.php              # User model
│   ├── Barang.php            # Barang model
│   ├── StokMasuk.php         # Stok masuk model
│   ├── StokKeluar.php        # Stok keluar model
│   └── Permintaan.php        # Permintaan model
├── controllers/               # (Untuk pengembangan selanjutnya)
├── views/
│   ├── layouts/
│   │   ├── main.php          # Main layout (authenticated)
│   │   └── auth.php          # Auth layout (login)
│   ├── auth/
│   │   ├── login.php         # Login page
│   │   └── logout.php        # Logout handler
│   ├── admin/                # Admin pages
│   │   ├── dashboard.php
│   │   ├── barang.php
│   │   ├── stok-masuk.php
│   │   ├── stok-keluar.php
│   │   ├── permintaan.php
│   │   ├── laporan.php
│   │   └── *-handler.php     # Form handlers
│   ├── karyawan/             # Employee pages
│   │   ├── dashboard.php
│   │   ├── stok.php
│   │   ├── permintaan.php
│   │   └── permintaan-handler.php
│   ├── owner/                # Owner pages
│   │   ├── dashboard.php
│   │   ├── laporan-stok.php
│   │   └── laporan-transaksi.php
│   └── error/
│       └── 403.php           # Forbidden page
├── assets/
│   ├── css/
│   │   └── style.css         # Custom styles
│   └── js/
│       └── main.js           # JavaScript
├── database/
│   └── schema.sql            # Database schema + sample data
└── index.php                 # Bootstrap file
```

## 🔧 Business Logic

### Stok Management
- **Stok bertambah** saat ada input stok masuk atau permintaan disetujui
- **Stok berkurang** saat ada stok keluar atau permintaan disetujui
- **Permintaan ditolak otomatis** jika stok tidak mencukupi

### Role-Based Access
- Setiap role hanya bisa mengakses halaman yang sesuai
- Redirect otomatis berdasarkan role setelah login
- Protection di setiap halaman dengan `requireRole()`

### Security Features
- Password hashing dengan bcrypt
- Session management
- SQL injection prevention (PDO prepared statements)
- XSS prevention (htmlspecialchars)
- CSRF token ready

## 💡 Fitur Optional (Ready to Extend)

- [ ] Notifikasi real-time (WebSocket)
- [ ] Grafik stok dengan Chart.js
- [ ] Export laporan ke PDF (DomPDF)
- [ ] Export laporan ke Excel (PhpSpreadsheet)
- [ ] REST API untuk mobile app
- [ ] User management page
- [ ] Audit log
- [ ] Barcode/QR code support

## 🚀 Cara Penggunaan

### Admin Gudang
1. Login sebagai admin
2. Tambah barang di menu "Barang"
3. Input stok masuk/keluar sesuai kebutuhan
4. Review permintaan barang dari karyawan
5. Lihat laporan di menu "Laporan"

### Karyawan
1. Login sebagai karyawan
2. Lihat stok barang yang tersedia
3. Buat permintaan barang jika butuh
4. Monitor status permintaan

### Owner
1. Login sebagai owner
2. Lihat dashboard untuk ringkasan
3. Akses laporan stok dan transaksi
4. Monitor aktivitas gudang

## 🐛 Troubleshooting

### Error: "Connection failed"
- Pastikan MySQL sudah running di XAMPP
- Cek kredensial di `config/database.php`
- Pastikan database `gudang_barang` sudah dibuat

### Halaman blank/error 500
- Enable error reporting di `index.php`:
  ```php
  define('APP_ENV', 'development');
  ```
- Cek error log di XAMPP

### CSS/JS tidak load
- Pastikan `APP_URL` di `config/database.php` sesuai
- Default: `http://localhost/gudang-app`

## 📝 Development Notes

### Menambah User Baru
```php
// Bisa via phpMyAdmin atau menggunakan User model
$user = new User();
$user->create([
    'nama' => 'Nama User',
    'email' => 'email@example.com',
    'password' => 'password123',
    'role' => 'admin' // atau 'karyawan', 'owner'
]);
```

### Backup Database
```bash
# Via phpMyAdmin: Export database
# Atau via command line:
mysqldump -u root gudang_barang > backup.sql
```

## 🤝 Kontribusi

Silakan fork dan buat pull request untuk pengembangan lebih lanjut.

Area yang bisa dikembangkan:
- UI/UX enhancement
- Additional features (notifications, charts, export)
- Security hardening
- API development
- Testing (PHPUnit)

## 📄 License

MIT License - Feel free to use this project for learning or production.

## 👨‍💻 Author

Dibuat sebagai sistem informasi gudang yang terstruktur dan mudah dikembangkan.

---

**Happy Coding! 🎉**