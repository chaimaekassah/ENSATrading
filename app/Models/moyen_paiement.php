<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class moyen_paiement extends Model
{
    use HasFactory;
    protected $fillable=[
        'type_moyen'
    ];

     

     // Un moyen de paiement appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Un moyen de paiement peut être utilisé dans plusieurs commandes
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
