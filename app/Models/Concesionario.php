<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Concesionario extends Model
{
    use HasFactory;

    // Relacion uno a Muchos
    public function automovils(){
        return $this->hasMany('App\Models\Automovil');
    }

    // Relacion uno a Muchos
    public function asesors(){
        return $this->hasMany('App\Models\Asesor');
    }

    protected $fillable = [
        'nombre',
        'ubicacion',
        'ciudad',
    ];
}
