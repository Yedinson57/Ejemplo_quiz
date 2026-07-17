<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    // Relacion uno a Muchos
    public function compras(){
        return $this->hasMany('App\Models\Compra');
    }

    protected $fillable = [
        'nombre',
        'email',
        'celular',
    ];
}
