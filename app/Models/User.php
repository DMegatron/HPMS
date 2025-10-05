<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        if ($email === 'warden.boyshostel@adamasuniversity.ac.in') {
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
        $allowedDomains = ['stu.adamasuniversity.ac.in', 'riceindia.org'];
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
}
