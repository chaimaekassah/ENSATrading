<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class actif extends Model
{
    use HasFactory;
    protected $fillable=[
       'user_id',
       'type',
       'nom',
       'prix',
    ];
     
    
    // Un actif peut être utilisé dans plusieurs commandes
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}