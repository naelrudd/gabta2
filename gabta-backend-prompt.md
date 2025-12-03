# Prompt: Migrasi Backend ke Framework PHP Modern

## Deskripsi Singkat

Buat backend API yang fungsional untuk sistem absensi / manajemen sesi dengan fitur autentikasi, manajemen user, sesi, dan attendance menggunakan **framework Laravel** (versi stabil terbaru), dengan **database MySQL 8.0+** sebagai storage utama.

**Catatan penting**: File ini adalah **standalone prompt** — semua instruksi, contoh kode, struktur database, dan konfigurasi sudah tercantum di sini. Tidak ada dependensi ke file README atau dokumentasi eksternal lainnya.

---

## Persyaratan Teknis

### Stack & Framework
- **Framework**: Laravel (versi 10.x atau 11.x terbaru)
- **PHP**: >= 8.1
- **Database**: MySQL 8.0+
- **Auth**: Laravel Sanctum untuk API token authentication
- **API Format**: RESTful JSON
- **CORS**: Dikonfigurasi untuk frontend (web React + mobile React Native)
- **Mail**: Mailtrap untuk development, SMTP untuk production
- **Storage**: Local filesystem untuk development, S3-compatible untuk production (opsional)

### Environment Variables
Buat file `.env` dengan konfigurasi ini:

```env
APP_NAME=Gabta
APP_ENV=local
APP_KEY=base64:GENERATE_THIS_WITH_php_artisan_key:generate
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gabta_db
DB_USERNAME=gabta_user
DB_PASSWORD=secret_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@gabta.app
MAIL_FROM_NAME="${APP_NAME}"

SANCTUM_STATEFUL_DOMAINS=localhost:3000,localhost:19006
```

---

## Struktur Database

### Tabel: `users`
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'student', -- admin, staff, student
    phone VARCHAR(20) NULL,
    avatar VARCHAR(255) NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Tabel: `sessions`
```sql
CREATE TABLE sessions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    course_code VARCHAR(50) NULL,
    location VARCHAR(255) NULL,
    start_at TIMESTAMP NOT NULL,
    end_at TIMESTAMP NOT NULL,
    qr_code TEXT NULL, -- JSON payload untuk validasi QR
    created_by BIGINT UNSIGNED NOT NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel: `attendances`
```sql
CREATE TABLE attendances (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id BIGINT REFERENCES sessions(id) ON DELETE CASCADE,
    user_id BIGINT REFERENCES users(id) ON DELETE CASCADE,
    status VARCHAR(20) NOT NULL DEFAULT 'present', -- present, late, absent
    checkin_at TIMESTAMP NOT NULL,
    source VARCHAR(20) DEFAULT 'qr', -- qr, manual
    location_lat DECIMAL(10, 8) NULL,
    location_lng DECIMAL(11, 8) NULL,
    metadata JSON NULL, -- data tambahan (device info, dll)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_session_user (session_id, user_id),
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Tabel: `personal_access_tokens` (Laravel Sanctum)
```sql
CREATE TABLE personal_access_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    token VARCHAR(64) UNIQUE NOT NULL,
    abilities TEXT NULL,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Fitur & Endpoint API

### 1. Autentikasi (`/api/auth`)

#### `POST /api/auth/register`
**Request:**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "student"
}
```
**Response (201):**
```json
{
  "success": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student"
    },
    "token": "1|abcdef123456..."
  }
}
```

#### `POST /api/auth/login`
**Request:**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```
**Response (200):**
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student"
    },
    "token": "2|xyz789..."
  }
}
```

#### `POST /api/auth/logout`
**Headers:** `Authorization: Bearer {token}`  
**Response (200):**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

#### `GET /api/user`
**Headers:** `Authorization: Bearer {token}`  
**Response (200):**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "student",
    "phone": null,
    "avatar": null
  }
}
```

---

### 2. Manajemen Sesi (`/api/sessions`)

#### `GET /api/sessions`
**Headers:** `Authorization: Bearer {token}`  
**Query params:** `?date=2025-11-19&course_code=CS101`  
**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Lecture - Introduction to Laravel",
      "description": "First session on Laravel basics",
      "course_code": "CS101",
      "location": "Room A301",
      "start_at": "2025-11-19T09:00:00Z",
      "end_at": "2025-11-19T11:00:00Z",
      "created_by": {
        "id": 2,
        "name": "Prof. Smith"
      }
    }
  ]
}
```

#### `POST /api/sessions` (Admin/Staff only)
**Headers:** `Authorization: Bearer {token}`  
**Request:**
```json
{
  "title": "Lecture - Introduction to Laravel",
  "description": "First session on Laravel basics",
  "course_code": "CS101",
  "location": "Room A301",
  "start_at": "2025-11-19T09:00:00",
  "end_at": "2025-11-19T11:00:00"
}
```
**Response (201):**
```json
{
  "success": true,
  "message": "Session created successfully",
  "data": {
    "id": 1,
    "title": "Lecture - Introduction to Laravel",
    "qr_code": "{\"session_id\":1,\"token\":\"abc123\",\"expires_at\":\"2025-11-19T11:00:00Z\"}"
  }
}
```

#### `PUT /api/sessions/{id}` (Admin/Staff only)
**Headers:** `Authorization: Bearer {token}`  
**Request:**
```json
{
  "title": "Updated Title",
  "location": "Room B201"
}
```
**Response (200):**
```json
{
  "success": true,
  "message": "Session updated successfully"
}
```

#### `DELETE /api/sessions/{id}` (Admin only)
**Headers:** `Authorization: Bearer {token}`  
**Response (200):**
```json
{
  "success": true,
  "message": "Session deleted successfully"
}
```

---

### 3. Absensi (`/api/attendance`)

#### `POST /api/attendance/submit`
**Headers:** `Authorization: Bearer {token}`  
**Request:**
```json
{
  "session_id": 1,
  "qr_token": "abc123",
  "location_lat": -6.200000,
  "location_lng": 106.816666,
  "source": "qr"
}
```
**Response (201):**
```json
{
  "success": true,
  "message": "Attendance recorded successfully",
  "data": {
    "id": 1,
    "session_id": 1,
    "user_id": 1,
    "status": "present",
    "checkin_at": "2025-11-19T09:15:00Z"
  }
}
```

#### `GET /api/attendance/session/{session_id}` (Staff/Admin)
**Headers:** `Authorization: Bearer {token}`  
**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "user": {
        "id": 1,
        "name": "John Doe",
        "email": "john@example.com"
      },
      "status": "present",
      "checkin_at": "2025-11-19T09:15:00Z",
      "source": "qr"
    }
  ]
}
```

#### `GET /api/attendance/user/{user_id}` (Own data or Admin)
**Headers:** `Authorization: Bearer {token}`  
**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "session": {
        "id": 1,
        "title": "Lecture - Introduction to Laravel",
        "start_at": "2025-11-19T09:00:00Z"
      },
      "status": "present",
      "checkin_at": "2025-11-19T09:15:00Z"
    }
  ]
}
```

---

### 4. QR Validation (`/api/qr`)

#### `POST /api/qr/validate`
**Headers:** `Authorization: Bearer {token}`  
**Request:**
```json
{
  "session_id": 1,
  "token": "abc123"
}
```
**Response (200):**
```json
{
  "success": true,
  "valid": true,
  "session": {
    "id": 1,
    "title": "Lecture - Introduction to Laravel",
    "start_at": "2025-11-19T09:00:00Z",
    "end_at": "2025-11-19T11:00:00Z"
  }
}
```

---

### 5. Manajemen User (`/api/users`) - Admin only

#### `GET /api/users`
**Headers:** `Authorization: Bearer {token}`  
**Query params:** `?role=student&search=john`  
**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "role": "student",
      "created_at": "2025-11-01T10:00:00Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 50,
    "per_page": 15
  }
}
```

#### `POST /api/users` (Admin creates user)
**Request:**
```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "password123",
  "role": "staff"
}
```

#### `PUT /api/users/{id}`
**Request:**
```json
{
  "name": "Jane Smith",
  "role": "admin"
}
```

#### `DELETE /api/users/{id}`
**Response (200):**
```json
{
  "success": true,
  "message": "User deleted successfully"
}
```

---

## Struktur Direktori Laravel

```
gabta-backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── SessionController.php
│   │   │   │   ├── AttendanceController.php
│   │   │   │   ├── QrController.php
│   │   │   │   └── UserController.php
│   │   ├── Middleware/
│   │   │   ├── CheckRole.php
│   │   │   └── EnsureJsonResponse.php
│   │   ├── Requests/
│   │   │   ├── Auth/
│   │   │   │   ├── RegisterRequest.php
│   │   │   │   └── LoginRequest.php
│   │   │   ├── Session/
│   │   │   │   ├── StoreSessionRequest.php
│   │   │   │   └── UpdateSessionRequest.php
│   │   │   └── Attendance/
│   │   │       └── SubmitAttendanceRequest.php
│   │   └── Resources/
│   │       ├── UserResource.php
│   │       ├── SessionResource.php
│   │       └── AttendanceResource.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Session.php
│   │   └── Attendance.php
│   ├── Services/
│   │   ├── QrService.php
│   │   └── AttendanceService.php
│   └── Exceptions/
│       └── Handler.php
├── database/
│   ├── migrations/
│   │   ├── 2014_10_12_000000_create_users_table.php
│   │   ├── 2019_12_14_000001_create_personal_access_tokens_table.php
│   │   ├── 2025_01_01_000002_create_sessions_table.php
│   │   └── 2025_01_01_000003_create_attendances_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── UserSeeder.php
│   │   ├── SessionSeeder.php
│   │   └── AttendanceSeeder.php
│   └── factories/
│       ├── UserFactory.php
│       ├── SessionFactory.php
│       └── AttendanceFactory.php
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
│   ├── Feature/
│   │   ├── AuthTest.php
│   │   ├── SessionTest.php
│   │   └── AttendanceTest.php
│   └── Unit/
│       ├── QrServiceTest.php
│       └── AttendanceServiceTest.php
├── .env.example
├── composer.json
├── phpunit.xml
└── README.md
```

---

## Implementasi Contoh

### 1. Model: `User.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'staff']);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function createdSessions()
    {
        return $this->hasMany(Session::class, 'created_by');
    }
}
```

### 2. Model: `Session.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'course_code',
        'location',
        'start_at',
        'end_at',
        'qr_code',
        'created_by',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'qr_code' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function isActive(): bool
    {
        $now = now();
        return $now->between($this->start_at, $this->end_at);
    }
}
```

### 3. Model: `Attendance.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_id',
        'status',
        'checkin_at',
        'source',
        'location_lat',
        'location_lng',
        'metadata',
    ];

    protected $casts = [
        'checkin_at' => 'datetime',
        'metadata' => 'array',
        'location_lat' => 'decimal:8',
        'location_lng' => 'decimal:8',
    ];

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### 4. Controller: `AuthController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'student',
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully',
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
            ],
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully',
        ]);
    }

    public function user(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => new UserResource($request->user()),
        ]);
    }
}
```

### 5. Controller: `SessionController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Session\StoreSessionRequest;
use App\Http\Requests\Session\UpdateSessionRequest;
use App\Http\Resources\SessionResource;
use App\Models\Session;
use App\Services\QrService;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function __construct(
        private QrService $qrService
    ) {}

    public function index(Request $request)
    {
        $query = Session::with('creator');

        if ($request->has('date')) {
            $query->whereDate('start_at', $request->date);
        }

        if ($request->has('course_code')) {
            $query->where('course_code', $request->course_code);
        }

        $sessions = $query->orderBy('start_at', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => SessionResource::collection($sessions),
            'meta' => [
                'current_page' => $sessions->currentPage(),
                'total' => $sessions->total(),
                'per_page' => $sessions->perPage(),
            ],
        ]);
    }

    public function store(StoreSessionRequest $request)
    {
        $session = Session::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
            'qr_code' => $this->qrService->generateQrData($request),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Session created successfully',
            'data' => new SessionResource($session),
        ], 201);
    }

    public function show(Session $session)
    {
        return response()->json([
            'success' => true,
            'data' => new SessionResource($session->load('creator', 'attendances.user')),
        ]);
    }

    public function update(UpdateSessionRequest $request, Session $session)
    {
        $session->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Session updated successfully',
            'data' => new SessionResource($session),
        ]);
    }

    public function destroy(Session $session)
    {
        $session->delete();

        return response()->json([
            'success' => true,
            'message' => 'Session deleted successfully',
        ]);
    }
}
```

### 6. Controller: `AttendanceController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\SubmitAttendanceRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\Session;
use App\Services\AttendanceService;

class AttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService
    ) {}

    public function submit(SubmitAttendanceRequest $request)
    {
        $attendance = $this->attendanceService->submit(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Attendance recorded successfully',
            'data' => new AttendanceResource($attendance),
        ], 201);
    }

    public function bySession(Session $session)
    {
        $attendances = $session->attendances()->with('user')->get();

        return response()->json([
            'success' => true,
            'data' => AttendanceResource::collection($attendances),
        ]);
    }

    public function byUser($userId)
    {
        $attendances = Attendance::where('user_id', $userId)
            ->with('session')
            ->orderBy('checkin_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => AttendanceResource::collection($attendances),
        ]);
    }
}
```

### 7. Service: `QrService.php`

```php
<?php

namespace App\Services;

use Illuminate\Support\Str;

class QrService
{
    public function generateQrData($request): array
    {
        return [
            'session_id' => null, // Will be filled after session creation
            'token' => Str::random(32),
            'expires_at' => $request->end_at,
        ];
    }

    public function validate(int $sessionId, string $token): bool
    {
        $session = \App\Models\Session::find($sessionId);

        if (!$session || !$session->isActive()) {
            return false;
        }

        return $session->qr_code['token'] === $token;
    }
}
```

### 8. Service: `AttendanceService.php`

```php
<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Session;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    public function __construct(
        private QrService $qrService
    ) {}

    public function submit(User $user, array $data): Attendance
    {
        $session = Session::findOrFail($data['session_id']);

        // Validate QR token
        if (isset($data['qr_token']) && !$this->qrService->validate($session->id, $data['qr_token'])) {
            throw ValidationException::withMessages([
                'qr_token' => ['Invalid or expired QR code.'],
            ]);
        }

        // Check if session is active
        if (!$session->isActive()) {
            throw ValidationException::withMessages([
                'session_id' => ['This session is not currently active.'],
            ]);
        }

        // Check duplicate
        $existing = Attendance::where('session_id', $session->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            throw ValidationException::withMessages([
                'session_id' => ['You have already checked in to this session.'],
            ]);
        }

        // Determine status based on time
        $status = $this->determineStatus($session);

        return Attendance::create([
            'session_id' => $session->id,
            'user_id' => $user->id,
            'status' => $status,
            'checkin_at' => now(),
            'source' => $data['source'] ?? 'qr',
            'location_lat' => $data['location_lat'] ?? null,
            'location_lng' => $data['location_lng'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    private function determineStatus(Session $session): string
    {
        $now = now();
        $gracePeriod = 15; // minutes

        if ($now->lessThanOrEqualTo($session->start_at->addMinutes($gracePeriod))) {
            return 'present';
        }

        return 'late';
    }
}
```

### 9. Middleware: `CheckRole.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized action.',
            ], 403);
        }

        return $next($request);
    }
}
```

### 10. Routes: `api.php`

```php
<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\QrController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Sessions
    Route::get('/sessions', [SessionController::class, 'index']);
    Route::get('/sessions/{session}', [SessionController::class, 'show']);
    
    Route::middleware('check.role:admin,staff')->group(function () {
        Route::post('/sessions', [SessionController::class, 'store']);
        Route::put('/sessions/{session}', [SessionController::class, 'update']);
    });
    
    Route::middleware('check.role:admin')->group(function () {
        Route::delete('/sessions/{session}', [SessionController::class, 'destroy']);
    });

    // Attendance
    Route::post('/attendance/submit', [AttendanceController::class, 'submit']);
    Route::get('/attendance/session/{session}', [AttendanceController::class, 'bySession'])
        ->middleware('check.role:admin,staff');
    Route::get('/attendance/user/{user}', [AttendanceController::class, 'byUser']);

    // QR
    Route::post('/qr/validate', [QrController::class, 'validate']);

    // Users (Admin only)
    Route::middleware('check.role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
    });
});
```

### 11. Migration: `create_sessions_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('course_code', 50)->nullable();
            $table->string('location')->nullable();
            $table->timestamp('start_at');
            $table->timestamp('end_at');
            $table->json('qr_code')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
```

### 12. Migration: `create_attendances_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('status', 20)->default('present');
            $table->timestamp('checkin_at');
            $table->string('source', 20)->default('qr');
            $table->decimal('location_lat', 10, 8)->nullable();
            $table->decimal('location_lng', 11, 8)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['session_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
```

### 13. Seeder: `UserSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gabta.app',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Staff
        User::create([
            'name' => 'Prof. Smith',
            'email' => 'staff@gabta.app',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
        ]);

        // Students
        User::factory(20)->create([
            'role' => 'student',
        ]);
    }
}
```

### 14. Test: `AuthTest.php`

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'student',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email', 'role'],
                    'token',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user',
                    'token',
                ],
            ]);
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/auth/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Logged out successfully',
            ]);
    }
}
```

---

## Setup & Deployment

### Instalasi Lokal

```bash
# Clone repository
git clone <repository-url> gabta-backend
cd gabta-backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Setup database (pastikan MySQL running)
# Edit .env untuk DB credentials

# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Start development server
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

### Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=AuthTest

# Run with coverage
php artisan test --coverage
```

### Docker (Opsional)

Buat `docker-compose.yml`:

```yaml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    ports:
      - "8000:8000"
    environment:
      - DB_HOST=db
      - DB_DATABASE=gabta_db
      - DB_USERNAME=gabta_user
      - DB_PASSWORD=secret_password
    depends_on:
      - db
    volumes:
      - .:/var/www/html

  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: gabta_db
      MYSQL_USER: gabta_user
      MYSQL_PASSWORD: secret_password
      MYSQL_ROOT_PASSWORD: root_password
    ports:
      - "3306:3306"
    volumes:
      - mysqldata:/var/lib/mysql
    command: --default-authentication-plugin=mysql_native_password

  maildev:
    image: maildev/maildev
    ports:
      - "1080:1080"
      - "1025:1025"

volumes:
  mysqldata:
```

Run dengan:
```bash
docker-compose up -d
docker-compose exec app php artisan migrate --seed
```

---

## Keamanan & Best Practices

### 1. Validation
- Selalu gunakan `FormRequest` untuk validasi input
- Sanitasi data sebelum masuk database
- Validasi format email, password strength, etc.

### 2. Authorization
- Gunakan middleware `CheckRole` untuk proteksi endpoint
- Implementasi policy untuk resource-specific authorization
- Jangan expose sensitive data di response

### 3. Rate Limiting
Tambahkan di `app/Providers/RouteServiceProvider.php`:

```php
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
});

RateLimiter::for('auth', function (Request $request) {
    return Limit::perMinute(5)->by($request->ip());
});
```

Apply di routes:
```php
Route::middleware(['throttle:auth'])->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);
});
```

### 4. CORS
Edit `config/cors.php`:

```php
return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => [
        'http://localhost:3000',
        'http://localhost:19006',
        env('FRONTEND_URL'),
    ],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
```

### 5. Logging
Log semua critical actions:

```php
use Illuminate\Support\Facades\Log;

Log::info('User logged in', ['user_id' => $user->id]);
Log::warning('Failed login attempt', ['email' => $request->email]);
Log::error('Attendance submission failed', ['error' => $e->getMessage()]);
```

---

## API Documentation (OpenAPI/Swagger)

Install Swagger:

```bash
composer require darkaonline/l5-swagger
php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"
```

Tambahkan annotations di controllers:

```php
/**
 * @OA\Post(
 *     path="/api/auth/login",
 *     summary="User login",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email","password"},
 *             @OA\Property(property="email", type="string", format="email", example="user@example.com"),
 *             @OA\Property(property="password", type="string", format="password", example="password123")
 *         )
 *     ),
 *     @OA\Response(response=200, description="Login successful"),
 *     @OA\Response(response=401, description="Invalid credentials")
 * )
 */
public function login(LoginRequest $request)
{
    // ...
}
```

Generate docs:
```bash
php artisan l5-swagger:generate
```

Akses di: `http://localhost:8000/api/documentation`

---

## Monitoring & Performance

### Query Optimization
- Gunakan eager loading untuk relasi: `->with('creator', 'attendances')`
- Index kolom yang sering di-query (email, session_id, user_id)
- Gunakan pagination untuk list endpoints

### Caching
```php
use Illuminate\Support\Facades\Cache;

$sessions = Cache::remember('sessions.today', 3600, function () {
    return Session::whereDate('start_at', today())->get();
});
```

### Queue untuk Heavy Tasks
```php
// Kirim email di background
Mail::to($user)->queue(new WelcomeEmail($user));

// Process bulk attendance import
ProcessAttendanceImport::dispatch($file);
```

---

## Troubleshooting

### Error: "SQLSTATE[HY000] [2002] Connection refused"
- Pastikan MySQL running
- Cek kredensial di `.env`
- Cek host & port (default: 3306)

### Error: "Unauthenticated"
- Pastikan token valid
- Cek header: `Authorization: Bearer {token}`
- Token mungkin expired, login ulang

### Error: "CSRF token mismatch"
- Disable CSRF untuk API routes (sudah default di Laravel)
- Pastikan menggunakan `/api/*` routes

---

## Checklist Implementasi

- [ ] Setup project Laravel
- [ ] Konfigurasi database & .env
- [ ] Buat migrations (users, sessions, attendances)
- [ ] Buat models dengan relasi
- [ ] Implementasi AuthController (register, login, logout)
- [ ] Implementasi SessionController (CRUD)
- [ ] Implementasi AttendanceController (submit, list)
- [ ] Implementasi QrService & AttendanceService
- [ ] Setup middleware (CheckRole, rate limiting)
- [ ] Buat seeders untuk sample data
- [ ] Tulis tests (Feature & Unit)
- [ ] Setup CORS
- [ ] Generate API documentation (Swagger)
- [ ] Testing manual via Postman/curl
- [ ] Deploy ke staging/production
- [ ] Setup monitoring & logging

---

## Deliverables

1. **Source Code Lengkap**
   - All controllers, models, services, migrations
   - Tests dengan coverage > 70%
   - Seeders untuk sample data

2. **Documentation**
   - README.md dengan setup instructions
   - API documentation (Swagger/OpenAPI)
   - Postman collection

3. **Configuration**
   - `.env.example` dengan semua required variables
   - `docker-compose.yml` (opsional)

4. **Scripts**
   - Setup script (bash/PowerShell)
   - Migration & seeder commands

---

## Kontak & Support

Jika ada pertanyaan atau issue, dokumentasikan di repository issues atau hubungi tim development.

**End of Document**
