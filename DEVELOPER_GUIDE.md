# GABTA v2.0 - Developer Documentation

## 🎨 Tema & Desain

### Warna Utama
- **Primary Blue**: `#0D6EFD` - Tombol utama, header, link
- **Purple**: `#8B5CF6` - Admin badge & elements
- **Green**: `#10B981` - Success states, student elements
- **Red**: `#EF4444` - Danger actions, delete buttons

### Komponen UI
- Mobile-first responsive design
- Card-based layout dengan shadow dan rounded corners
- Icons dari Heroicons (stroke outline style)
- Tailwind CSS utility classes
- Smooth transitions dan hover effects

## 🛠️ Developer Tools

### Akses Developer Tools
**URL**: `/dev-tools` (Admin only)

### Fitur Developer Tools:

#### 1. Auth Bypass Toggle
- Bypass authentication requirement
- Bypass email verification
- Tersimpan di localStorage

#### 2. Quick Actions
- **Clear Cache**: Hapus cache aplikasi
- **Clear LocalStorage**: Reset semua data lokal & logout
- **Run Migrations**: Link ke command artisan
- **Seed Database**: Link ke seeder command

#### 3. Dummy Data Viewer
Informasi lengkap tentang dummy users:
- **Admin**: admin@gabta.app / admin123
- **Teachers**: teacher@gabta.app / teacher123 (+ 4 lainnya)
- **Students**: student1-20@example.com / password

#### 4. Quick Login Buttons
Login cepat sebagai:
- Admin
- Teacher
- Student #1
- Student #2

## 👥 User Management (Admin)

### Akses
**URL**: `/admin/users` (Admin only)

### Fitur:
1. **Stats Cards**:
   - Total User
   - Admin count
   - Teacher count
   - Student count

2. **Search & Filter**:
   - Search by name, email, NIP/NIM
   - Filter by role (admin/teacher/student)

3. **CRUD Operations**:
   - ✅ Create user dengan form lengkap
   - ✅ Edit user (update semua field termasuk password optional)
   - ✅ Delete user dengan confirmation modal
   - ✅ View user list (mobile cards & desktop table)

4. **Responsive View**:
   - **Mobile**: Card-based list dengan action buttons
   - **Desktop**: Full table dengan semua kolom

### API Endpoints:
```
GET    /api/users           - List all users
POST   /api/users           - Create new user
PUT    /api/users/{id}      - Update user
DELETE /api/users/{id}      - Delete user
```

## 📊 Dashboard Views

### Admin Dashboard
**Features**:
- 4 stats cards (Users, Sessions, Attendance Today, Active Sessions)
- Quick Actions (User Management, Sessions, Dev Tools)
- System Info (Database, Laravel, Vue, Auth method)

### Teacher Dashboard
**Features**:
- 3 stats cards (My Sessions, Active, Total Attendance)
- Quick Actions (Create Session, View All Sessions)
- Recent sessions list (dummy data)

### Student Dashboard
**Features**:
- 3 stats cards (Available, My Attendance, Attendance Rate %)
- QR Scanner button (besar & prominent)
- Attendance history list (dummy data dengan status badges)

## 🎭 Dummy Data untuk Development

### Admin Account
```
Email: admin@gabta.app
Password: admin123
Role: admin
```

### Teacher Accounts
```
Email: teacher@gabta.app
Password: teacher123
Role: teacher

+ 4 teachers lainnya:
teacher2@example.com / password
teacher3@example.com / password
teacher4@example.com / password
teacher5@example.com / password
```

### Student Accounts
```
student1@example.com  / password
student2@example.com  / password
...
student20@example.com / password

Semua role: student
```

### Cara Generate Dummy Data
```bash
# Reset database dan seed
php artisan migrate:fresh --seed

# Atau hanya seed
php artisan db:seed
```

## 🧪 Testing Flow

### 1. Test sebagai Admin
```bash
# Login via Quick Login di Dev Tools
# Atau manual login: admin@gabta.app / admin123
```

**Test checklist**:
- ✅ View dashboard dengan stats
- ✅ Akses User Management
- ✅ Create new user
- ✅ Edit user
- ✅ Delete user
- ✅ Search & filter users
- ✅ Akses Dev Tools
- ✅ View Sessions
- ✅ Create Session

### 2. Test sebagai Teacher
```bash
# Login: teacher@gabta.app / teacher123
```

**Test checklist**:
- ✅ View teacher dashboard
- ✅ Create session dengan QR settings
- ✅ View sessions list
- ✅ Edit session
- ✅ View session detail & QR code
- ✅ View attendance list per session

### 3. Test sebagai Student
```bash
# Login: student1@example.com / password
```

**Test checklist**:
- ✅ View student dashboard
- ✅ Scan QR untuk presensi
- ✅ View attendance history
- ✅ Test QR validation (static, dynamic, location, wifi, combined)

## 📱 Mobile Testing

### Test Checklist Mobile View:
1. **Header**:
   - ✅ Hamburger menu berfungsi
   - ✅ User dropdown mobile
   - ✅ Navigation links

2. **Dashboard Cards**:
   - ✅ Stack vertical pada mobile
   - ✅ Stats cards readable
   - ✅ Quick actions accessible

3. **User Management**:
   - ✅ Card-based list di mobile
   - ✅ Search bar full width
   - ✅ Filter dropdown
   - ✅ Action buttons dalam card

4. **Forms**:
   - ✅ Modal responsive
   - ✅ Input fields full width
   - ✅ Buttons stack pada small screen

### Recommended Test Devices:
- iPhone SE (375px)
- iPhone 12/13/14 (390px)
- Samsung Galaxy (360px)
- iPad (768px)
- Desktop (1024px+)

## 🔧 Development Commands

### Frontend Development
```bash
# Start dev server dengan hot reload
npm run dev

# Build untuk production
npm run build

# Watch mode
npm run dev -- --host
```

### Backend Development
```bash
# Start Laravel server
php artisan serve

# Run migrations
php artisan migrate

# Fresh migration dengan seed
php artisan migrate:fresh --seed

# Generate API documentation
php artisan l5-swagger:generate

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Testing
```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=SessionTest

# Run dengan coverage
php artisan test --coverage
```

## 🔐 Auth Bypass untuk Development

### Cara Aktivasi:
1. Login sebagai admin
2. Buka Dev Tools (`/dev-tools`)
3. Toggle "Bypass Authentication"
4. Toggle "Bypass Email Verification"

### Efek:
- Auth bypass: Semua API endpoints dapat diakses tanpa token
- Email bypass: User baru otomatis verified

### ⚠️ PENTING:
- **JANGAN aktifkan di production!**
- Hanya untuk development & testing
- Data tersimpan di localStorage browser

## 📝 Coding Standards

### Vue Components
```vue
<script setup>
// Use Composition API
// Import dependencies
// Define reactive data
// Define methods
// Lifecycle hooks
</script>

<template>
  <!-- Mobile-first structure -->
  <!-- Use semantic HTML -->
  <!-- Tailwind utility classes -->
</template>
```

### Laravel Controllers
```php
// Use Request validation
// Return JSON responses
// Use try-catch for error handling
// Log important operations
```

### Naming Conventions:
- **Components**: PascalCase (`AppHeader.vue`)
- **Routes**: kebab-case (`/admin/users`)
- **Variables**: camelCase (`userData`)
- **Constants**: UPPER_SNAKE_CASE (`MAX_UPLOAD_SIZE`)

## 🚀 Deployment Checklist

### Pre-deployment:
- [ ] Run `npm run build`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Disable auth bypass
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure Brevo API key
- [ ] Set proper `APP_URL`
- [ ] Run migrations di production
- [ ] Setup cron untuk scheduled tasks

### Post-deployment:
- [ ] Test login flow
- [ ] Test QR generation
- [ ] Test email sending
- [ ] Test mobile responsiveness
- [ ] Check error logs
- [ ] Test all user roles

## 📚 Useful Links

- **API Documentation**: http://localhost:8000/api/documentation
- **Laravel Docs**: https://laravel.com/docs/11.x
- **Vue 3 Docs**: https://vuejs.org/guide/
- **Tailwind CSS**: https://tailwindcss.com/docs
- **Heroicons**: https://heroicons.com/

## 🐛 Common Issues

### Issue: "Target class [UserSeeder] does not exist"
**Solution**:
```bash
composer dump-autoload
php artisan db:seed
```

### Issue: Vite build gagal
**Solution**:
```bash
rm -rf node_modules
npm install
npm run build
```

### Issue: CORS error
**Solution**: Check `config/cors.php` dan pastikan origin allowed

### Issue: Token expired
**Solution**:
```bash
php artisan config:cache
# Atau logout dan login kembali
```

## 💡 Tips & Tricks

1. **Fast Login**: Gunakan Quick Login buttons di Dev Tools
2. **Auto-fill**: Remember Me akan auto-fill password di login
3. **Mobile Testing**: Use Chrome DevTools device toolbar (Cmd+Shift+M)
4. **API Testing**: Gunakan Swagger UI di `/api/documentation`
5. **Debug Mode**: Aktifkan `APP_DEBUG=true` di `.env` untuk melihat error detail

## 📧 Support

Untuk pertanyaan development, hubungi:
- **Email**: dev@gabta.my.id
- **Dokumentasi**: Check EMAIL_VERIFICATION.md untuk email system

---

**Last Updated**: November 19, 2025
**Version**: 2.0
