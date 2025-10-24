<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;
use Carbon\Carbon;

class LeavePass extends Model
{
    protected $fillable = [
        'user_id',
        'purpose',
        'from_date',
        'to_date',
        'destination',
        'guardian_contact',
        'status',
        'coordinator_approved',
        'warden_approved',
        'guardian_approved',
        'coordinator_remarks',
        'warden_remarks',
        'guardian_remarks',
        'coordinator_name',
        'qr_code',
        'actual_exit_time',
        'is_expired',
    ];

    protected $casts = [
        'from_date' => 'datetime',
        'to_date' => 'datetime',
        'actual_exit_time' => 'datetime',
        'actual_entry_time' => 'datetime',
        'coordinator_approved' => 'boolean',
        'warden_approved' => 'boolean',
        'guardian_approved' => 'boolean',
        'is_expired' => 'boolean',
        'is_overdue' => 'boolean',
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
    public function isFullyApproved(): bool
    {
        return $this->coordinator_approved && $this->warden_approved && $this->guardian_approved;
    }

    public function canBeApproved(): bool
    {
        return $this->status === 'pending';
    }

    public function generateQrCode(): void
    {
        if ($this->isFullyApproved() && !$this->qr_code) {
            $this->qr_code = 'LP-' . $this->id . '-' . Str::random(10);
            $this->status = 'approved';
            $this->save();
        }
    }

    /**
     * Get the QR code as SVG markup
     */
    public function getQrCodeSvg(): string
    {
        if (!$this->qr_code) {
            return '';
        }

        $qrService = app(\App\Services\QrCodeService::class);
        $data = $qrService->generateLeavePassData($this);
        
        return $qrService->generateSvg($data);
    }

    /**
     * Get the QR code as base64 encoded SVG
     */
    public function getQrCodeBase64(): string
    {
        if (!$this->qr_code) {
            return '';
        }

        $qrService = app(\App\Services\QrCodeService::class);
        $data = $qrService->generateLeavePassData($this);
        
        return $qrService->generateBase64Svg($data);
    }

    public function getDurationDays(): int
    {
        return Carbon::parse($this->from_date)->diffInDays(Carbon::parse($this->to_date)) + 1; // +1 to include both start and end dates
    }

    public function getApprovalStatus(): array
    {
        return [
            'coordinator' => $this->coordinator_approved ? 'approved' : 'pending',
            'warden' => $this->warden_approved ? 'approved' : 'pending',
            'guardian' => $this->guardian_approved ? 'approved' : 'pending',
        ];
    }

    public function getPendingApprovals(): array
    {
        $pending = [];
        
        if (!$this->coordinator_approved) {
            $pending[] = 'Coordinator/HOD';
        }
        
        if (!$this->warden_approved) {
            $pending[] = 'Warden';
        }
        
        if (!$this->guardian_approved) {
            $pending[] = 'Guardian';
        }
        
        return $pending;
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

    public function scopeAwaitingCoordinator($query)
    {
        return $query->where('coordinator_approved', false);
    }

    public function scopeAwaitingWarden($query)
    {
        return $query->where('warden_approved', false);
    }

    public function scopeAwaitingGuardian($query)
    {
        return $query->where('guardian_approved', false);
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
        static::saving(function ($leavePass) {
            // Auto-expire if past return date and still approved
            if ($leavePass->status === 'approved' && $leavePass->to_date < now()->toDateString()) {
                $leavePass->is_expired = true;
            }
        });
    }
}
