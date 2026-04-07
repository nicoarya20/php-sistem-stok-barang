# Sistem Informasi Gudang - Project Context

## Project Overview

A web-based warehouse information system (**Sistem Informasi Gudang**) for managing inventory with multi-role access control. Built using native PHP following an MVC-inspired pattern, the application handles item management, stock tracking (incoming/outgoing), and employee request workflows.

**Key Features:**
- Multi-role authentication (Admin Gudang, Karyawan, Owner)
- CRUD for inventory items (Barang)
- Stock management (stock in / stock out)
- Employee request system with approve/reject workflow
- Role-specific dashboards and stock/transaction reports

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP Native (MVC-inspired pattern) |
| Database | MySQL (PDO with prepared statements) |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5, Bootstrap Icons |
| Charts | Chart.js (ready for extension) |
| Server | XAMPP (Apache + MySQL) |

## Architecture & Project Structure

```
gudang-app/
├── config/
│   └── database.php              # All config: DB creds, paths, app settings
├── core/
│   ├── Database.php              # Singleton PDO database class
│   └── Helper.php                # Global helpers (auth, flash, sanitize, CSRF)
├── models/
│   ├── User.php                  # User model
│   ├── Barang.php                # Inventory item model
│   ├── StokMasuk.php             # Stock-in model
│   ├── StokKeluar.php            # Stock-out model
│   └── Permintaan.php            # Request model
├── controllers/                   # Currently empty, reserved for future use
├── views/
│   ├── layouts/main.php           # Main layout (authenticated pages)
│   ├── layouts/auth.php           # Auth layout (login)
│   ├── auth/login.php             # Login page
│   ├── auth/logout.php            # Logout handler
│   ├── admin/                     # Admin-only pages (dashboard, CRUD, reports)
│   ├── karyawan/                  # Employee pages (view stock, make requests)
│   ├── owner/                     # Owner pages (read-only reports)
│   └── error/403.php              # Forbidden page
├── assets/
│   ├── css/style.css              # Custom styles
│   └── js/main.js                 # JavaScript
├── database/
│   └── schema.sql                 # Full DB schema + seed data
└── index.php                      # Bootstrap / autoloader
```

### Design Pattern

- **Singleton** for database connection (`Database::getInstance()`)
- **MVC-inspired**: Models handle data logic, views handle rendering, controllers directory is reserved but views currently contain inline PHP handlers
- **Role-based access control** via `requireRole($role)` helper that checks session and redirects unauthorized users

## Database Schema

Database: `gudang_barang`

| Table | Purpose |
|-------|---------|
| `users` | User accounts (admin, karyawan, owner) |
| `barang` | Inventory items with stock count |
| `stok_masuk` | Stock-in transactions (auto-increments stock) |
| `stok_keluar` | Stock-out transactions (auto-decrements stock) |
| `permintaan` | Employee requests (pending/disetujui/ditolak) |

## Running the Application

### Prerequisites
- XAMPP installed (Apache + MySQL)
- PHP 7.4+
- Modern web browser

### Setup Steps

1. **Start XAMPP**: Start Apache and MySQL in XAMPP Control Panel

2. **Import Database**:
   - Open `http://localhost/phpmyadmin`
   - Import `database/schema.sql`
   - Or via CLI: `mysql -u root < database/schema.sql`

3. **Configure Database** (if needed):
   - Edit `config/database.php`
   - Default: host=`localhost`, user=`root`, pass=``, db=`gudang_barang`

4. **Access the app**:
   ```
   http://localhost/gudang-app/views/auth/login.php
   ```

### Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin Gudang | admin@gudang.com | admin123 |
| Karyawan | karyawan@gudang.com | karyawan123 |
| Owner | owner@gudang.com | owner123 |

## Development Notes

### Environment Mode
Toggle in `config/database.php`:
```php
define('APP_ENV', 'development'); // or 'production'
```

### Security Features
- Password hashing with bcrypt (cost 10)
- PDO prepared statements (SQL injection prevention)
- `htmlspecialchars` sanitization (XSS prevention)
- CSRF token generation/verification helpers available
- Session-based authentication with role checking

### Key Helper Functions (core/Helper.php)
- `redirect($url)` — Redirect to app-relative URL
- `isLoggedIn()` / `currentUser()` / `hasRole($role)` — Auth checks
- `requireAuth()` / `requireRole($role)` — Page protection
- `setFlash()` / `getFlash()` — Session flash messages
- `sanitize($data)` — Input sanitization
- `formatRupiah($angka)` — Currency formatting
- `generateCSRFToken()` / `verifyCSRFToken($token)` — CSRF protection

### Business Logic
- **Stock increases** on stock-in entries or when requests are approved
- **Stock decreases** on stock-out entries or when requests are fulfilled
- **Requests auto-rejected** if insufficient stock
- Each role can only access pages matching their role (enforced via `requireRole()`)

### Model Pattern
All models follow the same pattern:
```php
class ModelName {
    private $db; // PDO instance from Database singleton

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    // CRUD methods using $this->db->query() / $this->db->prepare()
}
```

### Planned Extensions (from README)
- Real-time notifications (WebSocket)
- Charts with Chart.js
- PDF export (DomPDF)
- Excel export (PhpSpreadsheet)
- REST API for mobile apps
- User management page
- Audit logging
- Barcode/QR code support
