<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function create(){

        return view('cliente.create');

    }

    public function index(){

        $clientes = Cliente::all();

        return view('cliente.index',compact('clientes'));

    }

    public function admin(Request $request){

        return Cliente::create($request->all());

    }

    public function show ($id){

        $clientes=Cliente::find($id);

        return view('cliente.show',compact('clientes'));
        
    }

    public function edit(Cliente $clientes){

        return view('cliente.edit', compact('clientes'));
    }

    public function update(Request $request, Cliente $clientes){

        $clientes->update($request -> all());

        return redirect()->route('cliente.index');

    }

    public function destroy(Cliente $clientes)
    {
        $clientes->delete();
        return redirect()->route('cliente.index');
    }
}
