<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaction extends Model
{
    use HasFactory;
    protected $fillable=[
            'order_id',
            'type_tans',
            'actif_conerne',
            'montant',
            'date',
            'heure',
    ];

     // Une transaction appartient à UNE commande
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}