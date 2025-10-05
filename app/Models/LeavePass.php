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
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
        'actual_exit_time' => 'datetime',
        'coordinator_approved' => 'boolean',
        'warden_approved' => 'boolean',
        'guardian_approved' => 'boolean',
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
}
