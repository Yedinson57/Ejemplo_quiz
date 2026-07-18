<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Automovil;
use App\Models\Concesionario;

class AutomovilController extends Controller
{
    public function create(){

        $concesionarios = Concesionario::all();

        return view('automovil.create',compact('concesionarios'));

    }

    public function index(){

        $automovils = Automovil::all();

        return view('automovil.index',compact('automovils'));

    }

    public function admin(Request $request){

        return Automovil::create($request->all());

    }

    public function show ($id){

        $automovils=Automovil::find($id);

        return view('automovil.show',compact('automovils'));
        
    }

    public function edit(Automovil $automovils){

        $concesionarios = Concesionario::all();

        return view('automovil.edit', compact('automovils','concesionarios'));
    }

    public function update(Request $request, Automovil $automovils){

        $automovils->update($request -> all());

        return redirect()->route('automovil.index');

    }

    public function destroy(Automovil $automovils)
    {
        $automovils->delete();
        return redirect()->route('automovil.index');
    }
}
