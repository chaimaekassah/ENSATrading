<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class actif_order_paiement extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'order_id',
        'moyen_paiement',
    ];

     public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function actif()
    {
        return $this->belongsTo(Actif::class);
    }
    public function moyen_paiement()
    {
        return $this->belongsTo(Moyen_paiement::class);
    }
}
