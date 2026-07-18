@extends('layouts.app')

@section('content')
<div class="py-5 rounded-4" style="background-color: #f4f6f9;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    
                    <div class="card-header text-white text-center py-4" style="background-color: #006ba9; border-bottom: none;">
                        <h4 class="mb-0 fw-bold">Actualizar Automovil</h4>
                        <p class="mb-0 mt-1 small opacity-75">Modifique los parámetros del asesor seleccionado</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 bg-white">
                        <form action="{{ route('automovil.update', $automovils) }}" method="POST">
                            @csrf
                            @method('put')

                            <div class="mb-4">
                                <label for="marca" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Marca</label>
                                <input type="text" 
                                    id="marca"
                                    name="marca" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese la marca del automovil"
                                    value="{{ old('marca', $automovils->marca) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="modelo" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Modelo</label>
                                <input type="text" 
                                    id="modelo"
                                    name="modelo" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese la modelo del automovil"
                                    value="{{ old('modelo', $automovils->modelo) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="cilindraje" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Celular del Asesor</label>
                                <input type="text" 
                                    id="cilindraje"
                                    name="cilindraje" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese el cilindraje del automovil"
                                    value="{{ old('cilindraje', $automovils->cilindraje) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="concesionario_id" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Concesionario</label>
                                <select name="concesionario_id" id="concesionario_id" class="form-select form-select-lg bg-light border-0 rounded-3 text-dark fw-medium" required>
                                    @foreach($concesionarios as $concesionario)
                                        <option value="{{ $concesionario->id }}" {{ old('concesionario_id', $automovils->concesionario_id) == $concesionario->id ? 'selected' : '' }}>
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
                                    Actualizar Automovil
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