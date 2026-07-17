<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asesor;

class AsesorController extends Controller
{
    public function create(){

        return view('asesor.create');

    }

    public function index(){

        $asesors = Asesor::all();

        return view('asesor.index',compact('asesors'));

    }

    public function admin(Request $request){

        return Asesor::create($request->all());

    }

    public function show ($id){

        $asesors=Asesor::find($id);

        return view('asesor.show',compact('asesors'));
        
    }

    public function edit(Cliente $asesors){

        return view('asesor.edit', compact('asesors'));
    }

    public function update(Request $request, Asesor $asesors){

        $asesors->update($request -> all());

        return redirect()->route('asesor.index');

    }

    public function destroy(Asesor $asesors)
    {
        $asesors->delete();
        return redirect()->route('asesor.index');
    }
}
