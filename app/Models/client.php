<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class client extends Model
{
    use HasFactory;
    /**
     * Get all of the comments for the client
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function projetadmin(): HasMany
    {
        return $this->hasMany(projetadmin::class, 'client_id', 'client_id');
    }
    
}
