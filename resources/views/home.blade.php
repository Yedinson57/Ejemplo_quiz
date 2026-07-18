@extends('layouts.app')

@section('content')

<h1>Home</h1>

    <a class="btn btn-dark dropdown-toggle text-white fw-medium px-3 spear-dropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Ver Consultas
    </a>
    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
        <li><a class="dropdown-item py-2" href="/consulta1/list">Consulta 1</a></li>
        <li><a class="dropdown-item py-2" href="/consulta2/list">Consulta 2</a></li>
        <li><a class="dropdown-item py-2" href="/consulta3/list">Consulta 3</a></li>
    </ul>

@endsection