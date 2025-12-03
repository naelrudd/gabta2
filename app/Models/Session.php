<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Session extends Model
{
    use HasFactory;

    protected $table = 'class_sessions';

    protected $fillable = [
        'class_id',
        'title',
        'description',
        'session_name',
        'course_code',
        'location',
        'start_at',
        'end_at',
        'no_time_limit',
        'qr_mode',
        'qr_settings',
        'qr_token',
        'qr_refresh_interval',
        'location_lat',
        'location_lng',
        'location_radius',
        'allowed_wifi_ssids',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'qr_settings' => 'array',
            'allowed_wifi_ssids' => 'array',
            'location_lat' => 'decimal:8',
            'location_lng' => 'decimal:8',
        ];
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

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

    public function requiresLocationCheck(): bool
    {
        return in_array($this->qr_mode, ['location', 'combined']);
    }

    public function requiresWifiCheck(): bool
    {
        return in_array($this->qr_mode, ['wifi', 'combined']);
    }

    public function requiresDynamicQr(): bool
    {
        return $this->qr_mode === 'dynamic';
    }

    public function isStaticQr(): bool
    {
        return $this->qr_mode === 'static';
    }

    public function getCurrentQrToken(): string
    {
        if ($this->isStaticQr()) {
            return $this->qr_token;
        }

        if ($this->requiresDynamicQr()) {
            // Generate time-based token
            $interval = $this->qr_refresh_interval;
            $timestamp = floor(time() / $interval) * $interval;
            return hash('sha256', $this->id . $timestamp . $this->qr_token);
        }

        return $this->qr_token;
    }
}
