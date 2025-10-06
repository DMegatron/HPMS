<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'uuid',
        'hostel_room_no',
        'guardian_name',
        'guardian_contact_no',
        'guardian_relation',
        'student_id',
        'course',
        'year',
        'department',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Boot the model and add model events
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($user) {
            if (empty($user->uuid)) {
                $user->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if the user is a regular user.
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Determine the role based on email address.
     */
    public static function determineRoleFromEmail(string $email): string
    {
        if (in_array($email, [
            'wardenboyshostel@adamasuniversity.ac.in',
            'warden.boyshostel@adamasuniversity.ac.in',
            'admin@adamasuniversity.ac.in'
        ])) {
            return 'admin';
        }
        return 'user';
    }

    /**
     * Check if email domain is allowed.
     */
    public static function isAllowedDomain(string $email): bool
    {
        $domain = substr(strrchr($email, "@"), 1);
        $allowedDomains = [
            'stu.adamasuniversity.ac.in', 
            'adamasuniversity.ac.in',
            'riceindia.org'
        ];
        return in_array($domain, $allowedDomains);
    }

    /**
     * Get the gate passes for the user.
     */
    public function gatePasses()
    {
        return $this->hasMany(GatePass::class);
    }

    /**
     * Get the leave passes for the user.
     */
    public function leavePasses()
    {
        return $this->hasMany(LeavePass::class);
    }

    /**
     * Check if user has any pending gate passes for the weekend.
     */
    public function hasWeekendGatePass(): bool
    {
        $startOfWeekend = now()->startOfWeek()->addDays(5); // Saturday
        $endOfWeekend = now()->endOfWeek(); // Sunday
        
        return $this->gatePasses()
            ->where('status', 'approved')
            ->whereBetween('from_datetime', [$startOfWeekend, $endOfWeekend])
            ->exists();
    }

    /**
     * Get the user's full student information
     */
    public function getStudentInfoAttribute(): string
    {
        return "{$this->student_id} - {$this->course} {$this->year}";
    }

    /**
     * Get the user's guardian information formatted
     */
    public function getGuardianInfoAttribute(): string
    {
        return "{$this->guardian_name} ({$this->guardian_relation}) - {$this->guardian_contact_no}";
    }

    /**
     * Get the user's hostel information
     */
    public function getHostelInfoAttribute(): string
    {
        return "Room {$this->hostel_room_no}";
    }

    /**
     * Check if the user profile is complete
     */
    public function isProfileComplete(): bool
    {
        $requiredFields = [
            'student_id', 'hostel_room_no', 'course', 'year', 
            'department', 'guardian_name', 'guardian_contact_no', 'guardian_relation'
        ];

        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Scope to find users by hostel room
     */
    public function scopeByHostelRoom($query, $roomNumber)
    {
        return $query->where('hostel_room_no', $roomNumber);
    }

    /**
     * Scope to find users by course and year
     */
    public function scopeByCourseAndYear($query, $course, $year)
    {
        return $query->where('course', $course)->where('year', $year);
    }
}
