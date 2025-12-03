# GABTA - Sistem Absensi Modern

Backend API Laravel dengan Frontend Vue 3 untuk sistem manajemen absensi kampus.

## Stack Teknologi

- **Backend**: Laravel 11 + Laravel Sanctum
- **Frontend**: Vue 3 + Vite + Pinia + Vue Router
- **Database**: MySQL 8.0+
- **CSS**: Tailwind CSS 4.0

## Fitur

- ✅ Autentikasi (Register, Login, Logout)
- ✅ Manajemen User (Admin, Staff, Student)
- ✅ Manajemen Sesi (CRUD)
- ✅ Absensi dengan QR Code
- ✅ Role-based Access Control
- ✅ RESTful API
- ✅ Vue 3 SPA Frontend

## Persyaratan

- PHP >= 8.1
- Composer
- Node.js >= 18
- MySQL >= 8.0

## Instalasi

### 1. Clone & Install Dependencies

```powershell
cd gabta2
composer install
npm install
```

### 2. Konfigurasi Environment

Database sudah dikonfigurasi di `.env`:

```env
DB_CONNECTION=mysql
DB_DATABASE=gabta_db
DB_USERNAME=gabta_user
DB_PASSWORD=secret_password
```

**Buat database MySQL:**

```sql
CREATE DATABASE gabta_db;
CREATE USER 'gabta_user'@'localhost' IDENTIFIED BY 'secret_password';
GRANT ALL PRIVILEGES ON gabta_db.* TO 'gabta_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Generate Key & Migrate Database

```powershell
php artisan migrate
php artisan db:seed
```

### 4. Jalankan Development Server

Terminal 1 - Laravel Backend:
```powershell
php artisan serve
```

Terminal 2 - Vite Frontend:
```powershell
npm run dev
```

Akses aplikasi di: **http://localhost:8000**

## Akun Default (Seeder)

| Role  | Email              | Password   |
|-------|--------------------|------------|
| Admin | admin@gabta.app    | admin123   |
| Staff | staff@gabta.app    | staff123   |

## API Endpoints

### Authentication
- `POST /api/auth/register` - Register user baru
- `POST /api/auth/login` - Login
- `POST /api/auth/logout` - Logout
- `GET /api/user` - Get user profile

### Sessions (Protected)
- `GET /api/sessions` - List semua sesi
- `POST /api/sessions` - Buat sesi baru (Staff/Admin)
- `GET /api/sessions/{id}` - Detail sesi
- `PUT /api/sessions/{id}` - Update sesi (Staff/Admin)
- `DELETE /api/sessions/{id}` - Hapus sesi (Admin)

### Attendance (Protected)
- `POST /api/attendance/submit` - Submit absensi
- `GET /api/attendance/session/{id}` - List absensi per sesi (Staff/Admin)
- `GET /api/attendance/user/{id}` - Riwayat absensi user

## Testing

```powershell
php artisan test
```

## License

MIT License
