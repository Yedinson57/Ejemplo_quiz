@extends('layouts.app')

@section('content')

<div class="py-5 rounded-4" style="background-color: #f4f6f9;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    
                    <div class="card-header text-white text-center py-4" style="background-color: #006ba9; border-bottom: none;">
                        <h4 class="mb-0 fw-bold">Registrar Nuevo Asesor</h4>
                        <p class="mb-0 mt-1 small opacity-75">Complete los datos solicitados a continuación</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 bg-white">
                        <form action="{{ route('asesor.admin') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="form-floating mb-3">
                                <input type="text" 
                                    class="form-control focus-ring" 
                                    id="nombre" 
                                    name="nombre" 
                                    placeholder="Nombre del asesor" 
                                    required>
                                <label for="nombre" class="text-secondary">Nombre del asesor</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="email" 
                                    class="form-control focus-ring" 
                                    id="email" 
                                    name="email" 
                                    placeholder="Email del asesor" 
                                    required>
                                <label for="email" class="text-secondary">Email del asesor</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" 
                                    class="form-control focus-ring" 
                                    id="celular" 
                                    name="celular" 
                                    placeholder="Telefono del asesor" 
                                    required>
                                <label for="celular" class="text-secondary">Telefono del asesor</label>
                            </div>

                            <div class="form-floating mb-4">
                                <select name="concesionario_id" id="asesor_concesionario_id" class="form-select" required>
                                    <option value="" selected disabled>Seleccione una opción...</option>
                                    @foreach ($concesionarios as $concesionario)
                                        <option value="{{ $concesionario->id }}">{{ $concesionario->nombre }}</option>
                                    @endforeach
                                </select>
                                <label for="asesor_concesionario_id" class="text-secondary">Asignar Concesionario</label>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="/" class="btn btn-outline-secondary px-4 py-2 fw-medium rounded-3">
                                    Cancelar
                                </a>
                                <button type="submit" class="btn btn-dark px-5 py-2 fw-bold rounded-3">
                                    Guardar Registro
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