@extends('layouts.crud')

@section('title', $trashed ? 'Papelera de personas' : 'Personas')

@section('content')
    <div class="page-heading">
        <div><p class="muted">Registros</p><h1>{{ $trashed ? 'Papelera de personas' : 'Personas' }}</h1></div>
        <div class="actions">
            @if ($trashed)
                <a class="button" href="{{ route('personas.index') }}">Ver activas</a>
            @else
                <a class="button" href="{{ route('personas.trash') }}">Papelera</a>
                <a class="button button-primary" href="{{ route('personas.create') }}">Nueva persona</a>
            @endif
        </div>
    </div>

    <div class="search-tools">
        <form class="filters" method="GET" action="{{ $trashed ? route('personas.trash') : route('personas.index') }}" data-list-form data-region="personas-region" data-default-per-page="15">
            <label>Buscar por DNI o nombre
                <input type="search" name="q" maxlength="100" value="{{ $filters['q'] ?? '' }}" placeholder="Escribe un DNI o nombre">
            </label>
            <label>Departamento
                <select name="departamento_id">
                    <option value="">Todos los departamentos</option>
                    @foreach ($departamentos as $departamento)
                        <option value="{{ $departamento->id }}" @selected((string) ($filters['departamento_id'] ?? '') === (string) $departamento->id)>
                            {{ $departamento->nombre }}{{ $departamento->trashed() ? ' (en papelera)' : '' }}
                        </option>
                    @endforeach
                </select>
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

    <div id="personas-region" data-list-region>
        @include('personas._tabla', ['personas' => $personas, 'trashed' => $trashed])
    </div>
@endsection
