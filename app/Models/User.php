<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use Notifiable;

=======

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
>>>>>>> origin/main
    protected $fillable = [
        'name',
        'email',
        'password',
<<<<<<< HEAD
        'school_id',
        'role',
        'is_active',
    ];

=======
    ];
    public function teacher(){
          return $this->hasOne(Teacher::class);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
>>>>>>> origin/main
    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD
=======
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
>>>>>>> origin/main
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
<<<<<<< HEAD
            'is_active' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isLibrarian(): bool
    {
        return $this->role === 'librarian';
    }
     public function isReceptionist(): bool
    {
        return $this->role === 'receptionist';
    }

    public function isAccountant(): bool
    {
        return $this->role === 'accountant';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }
}
=======
        ];
    }
    public function role(): BelongsTo
{
    return $this->belongsTo(Role::class);
}

public function hasRole(string $role): bool
{
    return $this->role?->name === $role;
}

public function hasAnyRole(array $roles): bool
{
    return in_array($this->role?->name, $roles);
}

public function hasPermission(string $permission): bool
{
    if ($this->hasRole('super_admin')) {
        return true;
    }

    return $this->role?->hasPermission($permission) ?? false;
}
}
>>>>>>> origin/main
