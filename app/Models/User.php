<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'photo',
        'role',
        'bio',
        'competence',
        'experience',
        'telephone',
        'adresse'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    public function sendPasswordResetNotification($token)
{
    $this->notify(new \App\Notifications\ResetPasswordCustom($token));
}

/**
 * Get all of the comments for the User
 *
 * @return \Illuminate\Database\Eloquent\Relations\HasMany
 */
public function projet(): HasMany
{
    return $this->hasMany(projet::class, 'client_id', 'id');
}

/**
 * Get all of the comments for the User
 *
 * @return \Illuminate\Database\Eloquent\Relations\HasMany
 */
public function reviews(): HasMany
{
    return $this->hasMany(reviews::class, 'user_id', 'id');
}


// conversation
 // Messages envoyés
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Messages reçus
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    // Méthode pour compter tous les messages non lus
    public function totalUnreadMessages()
    {
        return $this->receivedMessages()->where('is_read', false)->count();
    }
/**
 * Get all of the comments for the User
 *
 * @return \Illuminate\Database\Eloquent\Relations\HasMany
 */
public function avancement(): HasMany
{
    return $this->hasMany(avancement::class, 'freelancer_id', 'id');
}
}
