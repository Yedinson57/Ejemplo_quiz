@extends('layouts.app')

@section('content')
<div class="py-5 rounded-4" style="background-color: #f4f6f9;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    
                    <div class="card-header text-white text-center py-4" style="background-color: #006ba9; border-bottom: none;">
                        <h4 class="mb-0 fw-bold">Actualizar Cliente</h4>
                        <p class="mb-0 mt-1 small opacity-75">Modifique los parámetros del cliente seleccionado</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 bg-white">
                        <form action="{{ route('cliente.update', $clientes) }}" method="POST">
                            @csrf
                            @method('put')

                            <div class="mb-4">
                                <label for="nombre" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Nombre del Cliente</label>
                                <input type="text" 
                                    id="nombre"
                                    name="nombre" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese el nombre oficial"
                                    value="{{ old('nombre', $clientes->nombre) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Email del cliente</label>
                                <input type="email" 
                                    id="email"
                                    name="email" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese el email"
                                    value="{{ old('email', $clientes->email) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="celular" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Celular del Cliente</label>
                                <input type="number" 
                                    id="celular"
                                    name="celular" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese el celular"
                                    value="{{ old('celular', $clientes->celular) }}" 
                                    required>
                            </div>

                            <hr class="my-4 opacity-25">

                            <div class="d-flex justify-content-center align-items-center gap-2 mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-light border fw-bold px-4 py-2 rounded-3">
                                    Cancelar
                                </a>
                                <button type="submit" class="btn text-white fw-bold px-4 py-2 rounded-3 shadow-sm" style="background-color: #006ba9;">
                                    Actualizar Cliente
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection