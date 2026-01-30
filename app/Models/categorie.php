<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class categorie extends Model
{
    use HasFactory;

    /**
     * Get all of the comments for the categorie
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function projet(): HasMany
    {
        return $this->hasMany(projet::class, 'categorie_id', 'id');
    }
}
