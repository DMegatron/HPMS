<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class QrScan extends Model
{
    protected $fillable = [
        'scannable_type',
        'scannable_id',
        'scan_type',
        'scanned_at',
        'scanned_by',
        'scanner_device',
        'notes',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    // Relationships
    public function scannable(): MorphTo
    {
        return $this->morphTo();
    }

    // Helper methods
    public function isExit(): bool
    {
        return $this->scan_type === 'exit';
    }

    public function isEntry(): bool
    {
        return $this->scan_type === 'entry';
    }

    // Scopes
    public function scopeExits($query)
    {
        return $query->where('scan_type', 'exit');
    }

    public function scopeEntries($query)
    {
        return $query->where('scan_type', 'entry');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('scanned_at', today());
    }
}
