<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'type_order',
        'quantité',
        'prix',
        'statut',
        'date_creation',
        'date_execution',
    ];
    // Une commande appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Une commande a plusieurs transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);  // Majuscule
    }

     // Une commande utilise un moyen de paiement
    public function moyen_paiement()
    {
        return $this->belongsTo(Moyen_paiement::class);
    }
    
}
