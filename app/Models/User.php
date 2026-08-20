<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    
    use HasFactory, Notifiable;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function visitors()
    {
        return $this->hasMany(Visitor::class, 'user_id');
    }

    public function isGuard(): bool
    {
        return in_array(strtolower($this->role ?? ''), ['guard', 'security_guard'], true);
    }

    public function isAdmin(): bool
    {
        return strtolower($this->role ?? '') === 'admin';
    }

    public function isManager(): bool
    {
        return strtolower($this->role ?? '') === 'manager';
    }

    public function isResident(): bool
    {
        return strtolower($this->role ?? '') === 'resident';
    }

    public function isStaff(): bool
    {
        return in_array(strtolower($this->role ?? ''), ['staff', 'maintenance'], true);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
