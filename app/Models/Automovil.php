<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Automovil extends Model
{
    use HasFactory;

    // relación de muchos a uno
    public function concesionario(){
        return $this->belongsTo('App\Models\Concesionario');
    }

    //  Relacion uno a uno
    public function compra(){
        return $this->hasOne('App\Models\Compra');
    }

    protected $fillable = [
        'marca',
        'modelo',
        'cilindraje',
        'concesionario_id',
    ];
}
