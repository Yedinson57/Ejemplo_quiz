<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asesor extends Model
{
    use HasFactory;

    // relación de muchos a uno
    public function concesionario(){
        return $this->belongsTo('App\Models\Concesionario');
    }

    // Relacion uno a Muchos
    public function compras(){
        return $this->hasMany('App\Models\Compra');
    }

    protected $fillable = [
        'nombre',
        'email',
        'celular',
        'concesionario_id',
    ];
}
