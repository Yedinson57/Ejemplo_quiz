<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Asesor;
use App\Models\Cliente;
use App\Models\Automovil;

class CompraController extends Controller
{
    public function create(){

        $asesors = Asesor::all();
        $clientes = Cliente::all();
        $automovils = Automovil::all();

        return view('compra.create',compact('asesors','clientes','automovils'));

    }

    public function index(){

        $compras = Compra::all();

        return view('compra.index',compact('compras'));

    }

    public function admin(Request $request){

        return Compra::create($request->all());

    }

    public function show ($id){

        $compras=Compra::find($id);

        return view('compra.show',compact('compras'));
        
    }

    public function edit(Compra $compras){

        $asesors = Asesor::all();
        $clientes = Cliente::all();
        $automovils = Automovil::all();

        return view('compra.edit', compact('compras','asesors','clientes','automovils'));
    }

    public function update(Request $request, Compra $compras){

        $compras->update($request -> all());

        return redirect()->route('compra.index');

    }

    public function destroy(Compra $compras)
    {
        $compras->delete();
        return redirect()->route('compra.index');
    }
}
