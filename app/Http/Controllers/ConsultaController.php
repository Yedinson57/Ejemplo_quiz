<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;

class ConsultaController extends Controller
{
    //

    public function consulta1(){
        $compras = Compra::where('asesor_id', 2) ->get();
        return [
            'compras'=>$compras
        ];
    }
    public function consulta2(){
        $compras = Compra::where('cliente_id', 1)->get();
        return[
            'compras'=>$compras
        ];
    }

    public function consulta3(){
        $compras=Compra::with('cliente', 'asesor')->get();
        return[
            'compras'=>$compras
        ];
    }


}