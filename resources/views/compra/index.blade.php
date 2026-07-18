@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="container">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h2 class="fw-bold text-dark mb-1">Listado de Compras</h2>
                <p class="text-muted small mb-0">Visualice, edite o elimine las compras registradas.</p>
            </div>
            <a href="{{ route('compra.create') }}" class="btn text-white fw-bold px-4 py-2 shadow-sm d-inline-flex align-items-center gap-2" style="background-color: #006ba9;">
                Nueva Compra
            </a>
        </div>

        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    
                    <table id="idCompra" class="table table-hover align-middle mb-0" style="width:100%">
                        <thead class="table-dark" style="background-color: #212529;">
                            <tr>
                                <th class="ps-4 py-3" style="width: 15%">Código ID</th>
                                <th class="py-3" style="width: 50%">Fecha de la compra</th>
                                <th class="py-3" style="width: 50%">Valor</th>
                                <th class="py-3" style="width: 50%">Asesor</th>
                                <th class="py-3" style="width: 50%">Cliente</th>
                                <th class="py-3" style="width: 50%">Automovil</th>

                                <th class="text-center py-3" style="width: 35%">Acciones de Gestión</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @foreach ($compras as $compra)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">#{{ $compra->id }}</td>
                                    <td class="fw-medium text-dark">{{ $compra->fecha }}</td>
                                    <td class="fw-medium text-dark">{{ $compra->valor }}</td>
                                    <td class="fw-medium text-dark">{{ $compra->asesor_id }}</td>
                                    <td class="fw-medium text-dark">{{ $compra->cliente_id }}</td>
                                    <td class="fw-medium text-dark">{{ $compra->automovil_id }}</td>
                                    
                                    <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        
                                        <a href="{{ route('compra.show', $compra->id) }}" 
                                        class="btn btn-sm btn-light border fw-medium d-inline-flex justify-content-center align-items-center" 
                                        style="width: 90px; height: 32px;">
                                            Ver
                                        </a>
                                        
                                        <a href="{{ route('compra.edit', $compra->id) }}" 
                                        class="btn btn-sm btn-outline-dark fw-medium d-inline-flex justify-content-center align-items-center" 
                                        style="width: 90px; height: 32px;">
                                            Editar
                                        </a>
                                        
                                        <form action="{{ route('compra.destroy', $compra->id) }}" 
                                            method="POST" 
                                            class="d-inline-flex m-0" 
                                            style="width: 90px;"
                                            onsubmit="return confirm('¿Está completamente seguro de eliminar esta compra?')">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-danger fw-medium w-100 d-inline-flex justify-content-center align-items-center"
                                                    style="height: 32px;">
                                                Eliminar
                                            </button>
                                        </form>
                                        
                                    </div>
                                </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                </div>
            </div>
        </div>

    </div>
</div>
@endsection