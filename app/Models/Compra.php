<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    // relación de uno a uno
    public function automovil(){
        return $this->belongsTo('App\Models\automovil');
    }

    // relación de muchos a uno
    public function cliente(){
        return $this->belongsTo('App\Models\Cliente');
    }

    // relación de muchos a uno
    public function asesor(){
        return $this->belongsTo('App\Models\Asesor');
    }

    protected $fillable = [
        'fecha',
        'valor',
        'asesor_id',
        'cliente_id',
        'automovil_id',        
    ];
}
