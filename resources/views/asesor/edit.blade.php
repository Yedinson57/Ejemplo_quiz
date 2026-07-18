@extends('layouts.app')

@section('content')
<div class="py-5 rounded-4" style="background-color: #f4f6f9;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    
                    <div class="card-header text-white text-center py-4" style="background-color: #006ba9; border-bottom: none;">
                        <h4 class="mb-0 fw-bold">Actualizar Asesor</h4>
                        <p class="mb-0 mt-1 small opacity-75">Modifique los parámetros del asesor seleccionado</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 bg-white">
                        <form action="{{ route('asesor.update', $asesors) }}" method="POST">
                            @csrf
                            @method('put')

                            <div class="mb-4">
                                <label for="nombre" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Nombre del Asesor</label>
                                <input type="text" 
                                    id="nombre"
                                    name="nombre" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese el nombre oficial"
                                    value="{{ old('nombre', $asesors->nombre) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="email" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Email del Asesor</label>
                                <input type="email" 
                                    id="email"
                                    name="email" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese el email"
                                    value="{{ old('email', $asesors->email) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="celular" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Celular del Asesor</label>
                                <input type="number" 
                                    id="celular"
                                    name="celular" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese el celular"
                                    value="{{ old('celular', $asesors->celular) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="concesionario_id" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Concesionario Asignado</label>
                                <select name="concesionario_id" id="concesionario_id" class="form-select form-select-lg bg-light border-0 rounded-3 text-dark fw-medium" required>
                                    @foreach($concesionarios as $concesionario)
                                        <option value="{{ $concesionario->id }}" {{ old('concesionario_id', $asesors->concesionario_id) == $concesionario->id ? 'selected' : '' }}>
                                            {{ $concesionario->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <hr class="my-4 opacity-25">

                            <div class="d-flex justify-content-center align-items-center gap-2 mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-light border fw-bold px-4 py-2 rounded-3">
                                    Cancelar
                                </a>
                                <button type="submit" class="btn text-white fw-bold px-4 py-2 rounded-3 shadow-sm" style="background-color: #006ba9;">
                                    Actualizar Asesor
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