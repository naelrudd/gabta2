<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoEmailService
{
    private string $apiKey;
    private string $apiUrl = 'https://api.brevo.com/v3/smtp/email';

    public function __construct()
    {
        $this->apiKey = config('services.brevo.api_key');
    }

    public function sendVerificationEmail(string $toEmail, string $toName, string $verificationUrl, int $expiryMinutes = 60): bool
    {
        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'accept' => 'application/json',
            ])->post($this->apiUrl, [
                'sender' => [
                    'name' => config('app.name'),
                    'email' => config('mail.from.address'),
                ],
                'to' => [
                    [
                        'email' => $toEmail,
                        'name' => $toName,
                    ],
                ],
                'subject' => 'Verify Your Email - ' . config('app.name'),
                'htmlContent' => $this->getHtmlTemplate($toName, $verificationUrl, $expiryMinutes),
                'textContent' => $this->getTextTemplate($toName, $verificationUrl, $expiryMinutes),
            ]);

            if ($response->successful()) {
                Log::info('Verification email sent', ['email' => $toEmail]);
                return true;
            }

            Log::error('Failed to send verification email', [
                'email' => $toEmail,
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Email service exception', [
                'email' => $toEmail,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    private function getHtmlTemplate(string $name, string $verificationUrl, int $expiryMinutes): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .container { background-color: #f4f4f4; padding: 30px; border-radius: 10px; }
        .header { background-color: #4F46E5; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background-color: white; padding: 30px; border-radius: 0 0 10px 10px; }
        .button { display: inline-block; padding: 15px 30px; background-color: #4F46E5; color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
        .footer { text-align: center; margin-top: 30px; color: #777; font-size: 12px; }
        .warning { background-color: #FFF3CD; border-left: 4px solid #FFC107; padding: 10px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>GABTA Attendance System</h1>
        </div>
        <div class="content">
            <h2>Hello, {$name}!</h2>
            <p>Thank you for registering with GABTA Attendance System. Please verify your email address to complete your registration.</p>

            <p style="text-align: center;">
                <a href="{$verificationUrl}" class="button">Verify Email Address</a>
            </p>

            <div class="warning">
                <strong>⏰ Important:</strong> This verification link will expire in {$expiryMinutes} minutes.
            </div>

            <p>If the button above doesn't work, copy and paste this URL into your browser:</p>
            <p style="word-break: break-all; background-color: #f4f4f4; padding: 10px; border-radius: 5px;">
                {$verificationUrl}
            </p>

            <p><small>If you didn't create an account with us, please ignore this email.</small></p>
        </div>
        <div class="footer">
            <p>&copy; 2025 GABTA Attendance System. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
HTML;
    }

    private function getTextTemplate(string $name, string $verificationUrl, int $expiryMinutes): string
    {
        return <<<TEXT
Hello, {$name}!

Thank you for registering with GABTA Attendance System.

Please verify your email address by visiting the following link:
{$verificationUrl}

This verification link will expire in {$expiryMinutes} minutes.

If you didn't create an account with us, please ignore this email.

---
GABTA Attendance System
© 2025 All rights reserved.
TEXT;
    }
}
