<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is staff
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * Check if user is sekretariat
     */
    public function isSekretariat(): bool
    {
        return $this->role === 'sekretariat';
    }

    /**
     * Get members created by this user
     */
    public function createdMembers(): HasMany
    {
        return $this->hasMany(Member::class, 'created_by');
    }

    /**
     * Get members updated by this user
     */
    public function updatedMembers(): HasMany
    {
        return $this->hasMany(Member::class, 'updated_by');
    }

    /**
     * Get events created by this user
     */
    public function createdEvents(): HasMany
    {
        return $this->hasMany(ScoutEvent::class, 'created_by');
    }
}
