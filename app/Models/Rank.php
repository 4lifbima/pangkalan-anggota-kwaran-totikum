<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Rank extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get members with this rank
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'member_rank')
            ->withPivot(['assigned_at', 'notes'])
            ->withTimestamps();
    }
}
