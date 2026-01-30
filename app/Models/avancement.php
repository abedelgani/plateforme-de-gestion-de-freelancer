<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class avancement extends Model
{
    use HasFactory;
    /**
     * Get the user that owns the avancement
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function projet(): BelongsTo
    {
        return $this->belongsTo(projet::class, 'projet_id', 'id');
    }

    /**
     * Get the user that owns the avancement
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id', 'id');
    }
}
