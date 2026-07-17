<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Concesionario;

class ConcesionarioController extends Controller
{
    public function create(){

        return view('concesionario.create');

    }

    public function index(){

        $concesionarios = Concesionario::all();

        return view('concesionario.index',compact('concesionarios'));

    }

    public function admin(Request $request){

        return Concesionario::create($request->all());

    }

    public function show ($id){

        $concesionarios=Concesionario::find($id);

        return view('concesionario.show',compact('concesionarios'));
        
    }

    public function edit(Concesionario $concesionarios){

        return view('concesionario.edit', compact('concesionarios'));
    }

    public function update(Request $request, Concesionario $concesionarios){

        $concesionarios->update($request -> all());

        return redirect()->route('concesionario.index');

    }

    public function destroy(Concesionario $concesionarios)
    {
        $concesionarios->delete();
        return redirect()->route('concesionario.index');
    }
}
