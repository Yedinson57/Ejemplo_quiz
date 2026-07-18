@extends('layouts.app')

@section('content')
<div class="py-5 rounded-4" style="background-color: #f4f6f9;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    
                    <div class="card-header text-white text-center py-4" style="background-color: #006ba9; border-bottom: none;">
                        <h4 class="mb-0 fw-bold">Actualizar Compra</h4>
                        <p class="mb-0 mt-1 small opacity-75">Modifique los parámetros de la compra seleccionada</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 bg-white">
                        <form action="{{ route('compra.update', $compras) }}" method="POST">
                            @csrf
                            @method('put')

                            <div class="mb-4">
                                <label for="fecha" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Fecha</label>
                                <input type="date" 
                                    id="fecha"
                                    name="fecha" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese la fecha de la compra"
                                    value="{{ old('fecha', $compras->fecha) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="valor" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Valor</label>
                                <input type="number" 
                                    id="valor"
                                    name="valor" 
                                    class="form-control form-control-lg bg-light border-0 rounded-3 text-dark fw-medium" 
                                    placeholder="Ingrese el valor de la compra"
                                    value="{{ old('valor', $compras->valor) }}" 
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="asesor_id" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Asesor Asignado</label>
                                <select name="asesor_id" id="asesor_id" class="form-select form-select-lg bg-light border-0 rounded-3 text-dark fw-medium" required>
                                    @foreach($asesors as $asesor)
                                        <option value="{{ $asesor->id }}" {{ old('asesor_id', $compras->asesor_id) == $asesor->id ? 'selected' : '' }}>
                                            {{ $asesor->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="cliente_id" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Cliente</label>
                                <select name="cliente_id" id="cliente_id" class="form-select form-select-lg bg-light border-0 rounded-3 text-dark fw-medium" required>
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}" {{ old('cliente_id', $compras->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                            {{ $cliente->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="automovils_id" class="form-label text-muted small fw-bold text-uppercase tracking-wider">Automovil</label>
                                <select name="automovils_id" id="automovils_id" class="form-select form-select-lg bg-light border-0 rounded-3 text-dark fw-medium" required>
                                    @foreach($automovils as $automovil)
                                        <option value="{{ $cliente->id }}" {{ old('automovils_id', $compras->automovils_id) == $automovil->id ? 'selected' : '' }}>
                                            {{ $automovil->marca }}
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