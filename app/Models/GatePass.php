<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class GatePass extends Model
{
    protected $fillable = [
        'user_id',
        'purpose',
        'from_datetime',
        'to_datetime',
        'pass_type',
        'status',
        'guardian_contact',
        'guardian_approved',
        'warden_approved',
        'warden_remarks',
        'guardian_remarks',
        'qr_code',
        'actual_exit_time',
        'actual_entry_time',
        'is_overdue',
        'is_expired',
    ];

    protected $casts = [
        'from_datetime' => 'datetime',
        'to_datetime' => 'datetime',
        'actual_exit_time' => 'datetime',
        'actual_entry_time' => 'datetime',
        'guardian_approved' => 'boolean',
        'warden_approved' => 'boolean',
        'is_overdue' => 'boolean',
        'is_expired' => 'boolean',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function qrScans(): MorphMany
    {
        return $this->morphMany(QrScan::class, 'scannable');
    }

    // Helper methods
    public function isApproved(): bool
    {
        if ($this->pass_type === 'standard') {
            return $this->warden_approved;
        }
        
        // Special passes need both guardian and warden approval
        return $this->guardian_approved && $this->warden_approved;
    }

    public function canBeApproved(): bool
    {
        return $this->status === 'pending';
    }

    public function generateQrCode(): void
    {
        if ($this->status === 'approved' && !$this->qr_code) {
            $this->qr_code = 'GP-' . $this->id . '-' . Str::random(16);
            $this->save();
        }
    }

    public function getQrCodeSvg(): string
    {
        $qrService = app(\App\Services\QrCodeService::class);
        $data = $qrService->generateGatePassData($this);
        return $qrService->generateSvg($data, 300);
    }

    public function getQrCodeBase64(): string
    {
        $qrService = app(\App\Services\QrCodeService::class);
        $data = $qrService->generateGatePassData($this);
        return $qrService->generateBase64Svg($data, 300);
    }

    public function isOverdue(): bool
    {
        return now() > $this->to_datetime && !$this->actual_entry_time;
    }

    public function getDurationHours(): float
    {
        return $this->from_datetime->diffInHours($this->to_datetime);
    }

    public function isWeekend(): bool
    {
        return in_array($this->from_datetime->dayOfWeek, [0, 6]); // Sunday = 0, Saturday = 6
    }

    public function requiresSpecialApproval(): bool
    {
        // More than 4 hours, weekday, or more than once per weekend
        return $this->getDurationHours() > 4 || !$this->isWeekend();
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeOverdue($query)
    {
        return $query->where('is_overdue', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'approved')
                    ->where('is_expired', false);
    }

    public function scopeExpired($query)
    {
        return $query->where('is_expired', true);
    }

    protected static function booted()
    {
        static::saving(function ($gatePass) {
            // Auto-expire if:
            // 1. Student has returned (actual_entry_time exists) regardless of time
            // 2. Student hasn't gone out (no actual_exit_time) AND past entry time
            if ($gatePass->status === 'approved') {
                if ($gatePass->actual_entry_time !== null) {
                    $gatePass->is_expired = true;
                } elseif ($gatePass->actual_exit_time === null && $gatePass->to_datetime < now()) {
                    $gatePass->is_expired = true;
                }
            }
        });
    }
}
