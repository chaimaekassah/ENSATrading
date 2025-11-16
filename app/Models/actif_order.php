<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class actif_order extends Model
{
    use HasFactory;
    protected $fillable=[
        'actif_id',
        'order_id',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public function actif()
    {
        return $this->belongsTo(Actif::class);
    }
}
