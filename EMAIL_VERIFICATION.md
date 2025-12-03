# Email Verification System - GABTA Attendance

## Overview
Complete email verification system using Brevo Transactional Email API with 64-character tokens and 60-minute expiry.

## Features
✅ 64-character random verification token
✅ 60-minute expiration period
✅ HTML and text email templates
✅ Resend functionality with cooldown
✅ Vue.js verification pages
✅ Automatic redirect after verification

## Database Schema

### Table: `email_verifications`
```sql
CREATE TABLE email_verifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    expires_at TIMESTAMP NOT NULL,
    verified_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_email (email)
);
```

## Backend Components

### 1. Model: `EmailVerification.php`
**Location:** `app/Models/EmailVerification.php`

**Methods:**
- `isExpired()`: Check if token has expired (compares expires_at with current time)
- `isVerified()`: Check if email has been verified (checks verified_at is not null)

**Fillable Fields:**
- email
- token
- expires_at
- verified_at

**Casts:**
- expires_at: datetime
- verified_at: datetime

### 2. Service: `BrevoEmailService.php`
**Location:** `app/Services/BrevoEmailService.php`

**Configuration:**
- API URL: `https://api.brevo.com/v3/smtp/email`
- API Key: From `config/services.php` → `brevo.api_key` → `BREVO_API_KEY` env

**Methods:**
- `sendVerificationEmail($toEmail, $toName, $verificationUrl, $expiryMinutes)`
  - Sends both HTML and text email
  - Returns boolean success status
  - Logs all operations

**Email Template Variables:**
- `{{name}}`: Recipient name
- `{{verification_url}}`: Full verification link
- `{{expiry_minutes}}`: Token expiry duration (60 minutes)

**Email Content:**
- Subject: "Verify Your Email - GABTA Attendance System"
- HTML template with styled button and responsive design
- Plain text fallback
- Warning about 60-minute expiry
- Copy-paste URL option

### 3. Controller: `EmailVerificationController.php`
**Location:** `app/Http/Controllers/Api/EmailVerificationController.php`

**Endpoints:**

#### POST `/api/email/verify/send`
Send verification email.

**Request Body:**
```json
{
  "email": "user@example.com",
  "name": "User Name"
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Verification email sent successfully."
}
```

**Response (500):**
```json
{
  "success": false,
  "message": "Failed to send verification email. Please try again."
}
```

#### GET `/api/email/verify/{token}`
Verify email with token.

**Response (200):**
```json
{
  "success": true,
  "message": "Email verified successfully.",
  "data": {
    "email": "user@example.com",
    "verified_at": "2025-11-18T10:30:00.000000Z"
  }
}
```

**Response (404):**
```json
{
  "success": false,
  "message": "Invalid verification token."
}
```

**Response (400) - Already Verified:**
```json
{
  "success": false,
  "message": "Email already verified."
}
```

**Response (400) - Expired:**
```json
{
  "success": false,
  "message": "Verification token has expired. Please request a new one."
}
```

#### POST `/api/email/verify/resend`
Resend verification email.

**Request Body:**
```json
{
  "email": "user@example.com",
  "name": "User Name"
}
```

**Behavior:**
- Deletes old verification records for the email
- Generates new 64-character token
- Sends new email with updated expiry
- Returns same response as `/send` endpoint

## Frontend Components

### 1. CheckEmail.vue
**Location:** `resources/js/views/auth/CheckEmail.vue`
**Route:** `/check-email?email=user@example.com&name=User%20Name`

**Features:**
- Displays email icon and instructions
- Shows target email address
- Resend button with 60-second cooldown
- Auto-starts cooldown on mount
- Success/error message display
- Back to login link

**Props (via query params):**
- `email`: User's email address
- `name`: User's name (for resend)

**UI Elements:**
- Email inbox icon (24x24 SVG)
- Step-by-step instructions (numbered list)
- Countdown timer for resend button
- Disabled state during resend/cooldown
- Toast-style messages (green for success, red for error)

### 2. VerifyEmail.vue
**Location:** `resources/js/views/auth/VerifyEmail.vue`
**Route:** `/verify-email?token=...64_CHARACTER_TOKEN...`

**States:**

1. **Verifying** (loading):
   - Spinning loader animation
   - "Verifying your email..." message

2. **Success**:
   - Green checkmark icon (24x24 in 100x100 circle)
   - "Email Verified!" heading
   - Shows verified email address
   - 5-second countdown with auto-redirect
   - "Go to Login Now" button

3. **Error**:
   - Red X icon (24x24 in 100x100 circle)
   - "Verification Failed" heading
   - Error message from API
   - "Register Again" button
   - "Back to Login" button

**Flow:**
1. Extracts token from query params
2. Calls GET `/api/email/verify/{token}`
3. Handles response states
4. Auto-redirects to login after 5 seconds on success

## Router Configuration

**Location:** `resources/js/router/index.js`

**New Routes:**
```javascript
{
  path: '/check-email',
  name: 'check-email',
  component: () => import('@/views/auth/CheckEmail.vue'),
  meta: { requiresAuth: false }
},
{
  path: '/verify-email',
  name: 'verify-email',
  component: () => import('@/views/auth/VerifyEmail.vue'),
  meta: { requiresAuth: false }
}
```

## Environment Configuration

### Required Environment Variables

Add to `.env`:
```env
# Brevo Transactional Email API
BREVO_API_KEY=your_brevo_api_key_here

# Email sender configuration
MAIL_FROM_ADDRESS="noreply@gabta.my.id"
MAIL_FROM_NAME="GABTA Attendance System"

# Application URL (for verification links)
APP_URL=https://gabta.my.id
```

### Config File Updates

**config/services.php:**
```php
'brevo' => [
    'api_key' => env('BREVO_API_KEY'),
],
```

## Integration Steps

### Step 1: Get Brevo API Key
1. Sign up at https://www.brevo.com/
2. Go to Settings → SMTP & API → API Keys
3. Create new API key with "Transactional emails" permission
4. Copy key to `.env` file

### Step 2: Update Registration Flow (Optional)

To send verification email on registration, update `AuthController::register()`:

```php
use App\Services\BrevoEmailService;

public function register(RegisterRequest $request, BrevoEmailService $emailService)
{
    // ... existing user creation code ...
    
    // Send verification email
    $token = Str::random(64);
    EmailVerification::create([
        'email' => $user->email,
        'token' => $token,
        'expires_at' => now()->addMinutes(60),
    ]);
    
    $verificationUrl = config('app.url') . "/verify-email?token={$token}";
    $emailService->sendVerificationEmail(
        $user->email,
        $user->name,
        $verificationUrl,
        60
    );
    
    return response()->json([
        'success' => true,
        'message' => 'Registration successful. Please check your email to verify your account.',
        'redirect' => '/check-email?email=' . urlencode($user->email) . '&name=' . urlencode($user->name)
    ]);
}
```

### Step 3: Restrict Unverified Users (Optional)

Create middleware `EnsureEmailIsVerified.php`:

```php
public function handle(Request $request, Closure $next)
{
    $user = $request->user();
    
    if (!$user->email_verified_at) {
        return response()->json([
            'success' => false,
            'message' => 'Please verify your email address.'
        ], 403);
    }
    
    return $next($request);
}
```

Add `email_verified_at` column to `users` table:
```php
$table->timestamp('email_verified_at')->nullable();
```

## Testing

### Manual Testing Flow

1. **Send Verification Email:**
```bash
curl -X POST http://localhost:8000/api/email/verify/send \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","name":"Test User"}'
```

2. **Check Database:**
```sql
SELECT * FROM email_verifications WHERE email = 'test@example.com';
```

3. **Verify Email:**
```bash
curl http://localhost:8000/api/email/verify/{TOKEN_FROM_DATABASE}
```

4. **Test Expiry:**
```sql
UPDATE email_verifications 
SET expires_at = NOW() - INTERVAL 1 HOUR 
WHERE email = 'test@example.com';
```

5. **Test Resend:**
```bash
curl -X POST http://localhost:8000/api/email/verify/resend \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","name":"Test User"}'
```

### Frontend Testing

1. Navigate to `/check-email?email=test@example.com&name=Test%20User`
2. Click "Resend Verification Email"
3. Wait for 60-second cooldown
4. Copy token from database
5. Navigate to `/verify-email?token={TOKEN}`
6. Verify auto-redirect after 5 seconds

## Email Template Preview

### HTML Email (Styled)
- **Header:** Purple background (#4F46E5) with white "GABTA Attendance System" text
- **Body:** White background with greeting, instructions, blue button
- **Warning Box:** Yellow background (#FFF3CD) with timer icon and expiry notice
- **Footer:** Gray text with copyright
- **Button:** Purple (#4F46E5) with white text, rounded corners

### Text Email (Fallback)
```
Hello, Test User!

Thank you for registering with GABTA Attendance System.

Please verify your email address by visiting the following link:
https://gabta.my.id/verify-email?token=...

This verification link will expire in 60 minutes.

If you didn't create an account with us, please ignore this email.

---
GABTA Attendance System
© 2025 All rights reserved.
```

## Security Considerations

1. **Token Generation:**
   - Uses `Str::random(64)` for cryptographically secure tokens
   - 64 characters = extremely low collision probability

2. **Token Storage:**
   - Unique constraint on token column
   - Indexed email column for fast lookups

3. **Expiration:**
   - Hard-coded 60-minute expiry
   - Server-side timestamp validation
   - No client-side bypass possible

4. **Rate Limiting:**
   - Frontend: 60-second cooldown between resends
   - Backend: Consider adding Laravel rate limiting middleware

5. **Token Cleanup:**
   - Old tokens deleted on resend
   - Consider adding scheduled task to clean expired tokens:
   ```php
   Schedule::command('emails:cleanup-expired')->daily();
   ```

## Logs

All email operations are logged:

**Success:**
```
[INFO] Verification email sent: {"email":"user@example.com"}
```

**Failure:**
```
[ERROR] Failed to send verification email: {
  "email":"user@example.com",
  "status":400,
  "response":{"message":"Invalid API key"}
}
```

**Exception:**
```
[ERROR] Email service exception: {
  "email":"user@example.com",
  "error":"Connection timeout"
}
```

## Troubleshooting

### Email Not Sending
1. Check Brevo API key in `.env`
2. Verify sender email is verified in Brevo
3. Check Laravel logs: `storage/logs/laravel.log`
4. Test API key with curl:
```bash
curl -X POST https://api.brevo.com/v3/smtp/email \
  -H "api-key: YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"sender":{"email":"sender@example.com"},"to":[{"email":"recipient@example.com"}],"subject":"Test","htmlContent":"<p>Test</p>"}'
```

### Token Not Found
1. Check database: `SELECT * FROM email_verifications WHERE token = '...'`
2. Verify token is exactly 64 characters
3. Check if token expired: `SELECT expires_at FROM email_verifications WHERE token = '...'`

### Frontend Not Loading
1. Run `npm run build` after code changes
2. Clear browser cache
3. Check browser console for errors
4. Verify routes in `router/index.js`

## Status: READY FOR ACTIVATION

✅ All backend components implemented
✅ All frontend components created
✅ Database migration completed
✅ Routes configured
✅ Templates designed
✅ Documentation complete

**To activate:** Add `BREVO_API_KEY` to `.env` and integrate with registration flow.

**User Note:** "tapi untuk verifikasi nantian aja klo semua selesai"
