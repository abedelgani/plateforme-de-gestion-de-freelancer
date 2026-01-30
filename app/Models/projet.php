<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class projet extends Model
{
    use HasFactory;
    /**
     * Get the user that owns the projet
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(categorie::class, 'categorie_id', 'id');
    }

    /**
     * Get the user that owns the projet
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id', 'id');
    }
    /**
     * Get all of the comments for the projet
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(reviews::class, 'projet_id', 'id');
    }

// conversation
 // Relation avec les messages
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    // Relation avec le client (propriétaire du projet)
    public function User()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Méthode pour obtenir la dernière conversation
    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latest();
    }

    // Méthode pour compter les messages non lus
    public function unreadMessagesCount($userId)
    {
        return $this->messages()
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();
    }

/**
 * Get all of the comments for the projet
 *
 * @return \Illuminate\Database\Eloquent\Relations\HasMany
 */
public function avancement(): HasMany
{
    return $this->hasMany(avancement::class, 'projet_id', 'id');
}

}
