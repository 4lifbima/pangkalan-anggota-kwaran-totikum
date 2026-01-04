<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_number',
        'full_name',
        'birth_place',
        'birth_date',
        'gender',
        'address',
        'phone',
        'email',
        'joined_date',
        'status',
        'unit_id',
        'group_id',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'joined_date' => 'date',
        ];
    }

    /**
     * Get the unit this member belongs to
     */
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /**
     * Get the group this member belongs to
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Get the user who created this member
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this member
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get ranks assigned to this member
     */
    public function ranks(): BelongsToMany
    {
        return $this->belongsToMany(Rank::class, 'member_rank')
            ->withPivot(['assigned_at', 'notes'])
            ->withTimestamps()
            ->orderByPivot('assigned_at', 'desc');
    }

    /**
     * Get the current/latest rank of this member
     */
    public function currentRank(): BelongsToMany
    {
        return $this->ranks()->limit(1);
    }

    /**
     * Get event attendance records
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(EventAttendance::class);
    }

    /**
     * Get events attended by this member
     */
    public function events(): BelongsToMany
    {
        return $this->belongsToMany(ScoutEvent::class, 'event_attendance', 'member_id', 'event_id')
            ->withPivot(['status', 'remarks'])
            ->withTimestamps();
    }

    /**
     * Get group where this member is leader
     */
    public function leadingGroup(): HasOne
    {
        return $this->hasOne(Group::class, 'leader_member_id');
    }

    /**
     * Generate avatar URL
     */
    public function getAvatarUrlAttribute(): string
    {
        $name = urlencode($this->full_name);
        $colors = [
            'L' => ['bg' => 'dbeafe', 'color' => '1e40af'],
            'P' => ['bg' => 'fce7f3', 'color' => '9d174d'],
        ];
        $color = $colors[$this->gender] ?? ['bg' => 'f3e8ff', 'color' => '6b21a8'];
        
        return "https://ui-avatars.com/api/?name={$name}&background={$color['bg']}&color={$color['color']}";
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'green',
            'inactive' => 'slate',
            'graduate' => 'blue',
            'resign' => 'red',
            default => 'slate',
        };
    }
}
