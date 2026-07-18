@extends('layouts.app')

@section('content')

<div class="py-5 rounded-4" style="background-color: #f4f6f9;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    
                    <div class="card-header text-white text-center py-4" style="background-color: #006ba9; border-bottom: none;">
                        <h4 class="mb-0 fw-bold">Registrar Nueva Compra</h4>
                        <p class="mb-0 mt-1 small opacity-75">Complete los datos solicitados a continuación</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 bg-white">
                        <form action="{{ route('compra.admin') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="form-floating mb-3">
                                <input type="date" 
                                    class="form-control focus-ring" 
                                    id="fecha" 
                                    name="fecha" 
                                    placeholder="Fecha de la compra" 
                                    required>
                                <label for="fecha" class="text-secondary">Fecha</label>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="number" 
                                    class="form-control focus-ring" 
                                    id="valor" 
                                    name="valor" 
                                    placeholder="Valor de la compra" 
                                    required>
                                <label for="valor" class="text-secondary">Valor</label>
                            </div>

                            <div class="form-floating mb-4">
                                <select name="asesor_id" id="compra_asesor_id" class="form-select" required>
                                    <option value="" selected disabled>Seleccione una opción...</option>
                                    @foreach ($asesors as $asesor)
                                        <option value="{{ $asesor->id }}">{{ $asesor->nombre }}</option>
                                    @endforeach
                                </select>
                                <label for="compra_asesor_id" class="text-secondary">Asignar Asesor</label>
                            </div>

                            <div class="form-floating mb-4">
                                <select name="cliente_id" id="asesor_cliente_id" class="form-select" required>
                                    <option value="" selected disabled>Seleccione una opción...</option>
                                    @foreach ($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
                                    @endforeach
                                </select>
                                <label for="asesor_cliente_id" class="text-secondary">Asignar Cliente</label>
                            </div>

                            <div class="form-floating mb-4">
                                <select name="automovil_id" id="compra_automovil_id" class="form-select" required>
                                    <option value="" selected disabled>Seleccione una opción...</option>
                                    @foreach ($automovils as $automovil)
                                        <option value="{{ $automovil->id }}">{{ $automovil->marca }}</option>
                                    @endforeach
                                </select>
                                <label for="compra_automovil_id" class="text-secondary">Asignar Automovil</label>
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