<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class reviews extends Model
{
    use HasFactory;
    /**
     * Get the user that owns the reviews
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    /**
     * Get all of the comments for the reviews
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function projet(): HasMany
    {
        return $this->hasMany(projet::class, 'projet_id', 'id');
    }
    public function replies()
{
    return $this->hasMany(Reply::class, 'review_id');
}

}
