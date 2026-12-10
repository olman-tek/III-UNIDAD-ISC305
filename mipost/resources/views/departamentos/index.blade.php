@extends('layouts.crud')

@section('title', $trashed ? 'Papelera de departamentos' : 'Departamentos')

@section('content')
    <div class="page-heading">
        <div>
            <p class="muted">Catálogos</p>
            <h1>{{ $trashed ? 'Papelera de departamentos' : 'Departamentos' }}</h1>
        </div>
        <div class="actions">
            @if ($trashed)
                <a class="button" href="{{ route('departamentos.index') }}">Ver activos</a>
            @else
                <a class="button" href="{{ route('departamentos.trash') }}">Papelera</a>
                <a class="button button-primary" href="{{ route('departamentos.create') }}">Nuevo departamento</a>
            @endif
        </div>
    </div>

    <div class="search-tools">
        <form class="filters" method="GET" action="{{ $trashed ? route('departamentos.trash') : route('departamentos.index') }}" data-list-form data-region="departamentos-region" data-default-per-page="15">
            <label>Buscar por nombre
                <input type="search" name="q" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Escribe un nombre">
            </label>
            <label>Creado desde
                <input type="date" name="fecha_desde" value="{{ $filters['fecha_desde'] ?? '' }}">
            </label>
            <label>Creado hasta
                <input type="date" name="fecha_hasta" value="{{ $filters['fecha_hasta'] ?? '' }}">
            </label>
            <label>Filas por página
                <select name="per_page">
                    @foreach ([10, 15, 25, 50] as $cantidad)
                        <option value="{{ $cantidad }}" @selected((int) ($filters['per_page'] ?? 15) === $cantidad)>{{ $cantidad }}</option>
                    @endforeach
                </select>
            </label>
            <button class="primary" type="submit">Filtrar</button>
            <button type="reset">Limpiar</button>
        </form>
        <p data-list-status aria-live="polite"></p>
    </div>

    <div id="departamentos-region" data-list-region>
        @include('departamentos._tabla', ['departamentos' => $departamentos, 'trashed' => $trashed])
    </div>
@endsection
