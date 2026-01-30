<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;
     protected $fillable = [
        'client_id',
        'freelancer_id',
        'montant',
        'mode_paiement',
        'reference',
        'statut'
    ];

    public function client()
    {
        return $this->belongsTo(User::class,'client_id');
    }

    public function freelancer()
    {
        return $this->belongsTo(User::class,'freelancer_id');
    }
}
