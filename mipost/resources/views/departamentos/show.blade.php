@extends('layouts.crud')

@section('title', 'Departamento '.$departamento->nombre)

@section('content')
    <div class="page-heading">
        <div><p class="muted">Detalle de departamento</p><h1>{{ $departamento->nombre }}</h1></div>
        <div class="actions">
            <a class="button" href="{{ route('departamentos.index') }}">Volver</a>
            <a class="button" href="{{ route('departamentos.edit', $departamento) }}">Editar</a>
            <form method="POST" action="{{ route('departamentos.destroy', $departamento) }}" onsubmit="return confirm('¿Mover este departamento a la papelera?')">
                @csrf
                @method('DELETE')
                <button class="button-danger" type="submit">Eliminar</button>
            </form>
        </div>
    </div>
    <dl class="card details">
        <div><dt>Identificador</dt><dd>{{ $departamento->id }}</dd></div>
        <div><dt>Personas activas</dt><dd>{{ $departamento->personas_count }}</dd></div>
        <div><dt>Creado</dt><dd>{{ $departamento->created_at?->format('d/m/Y H:i') }}</dd></div>
        <div><dt>Última actualización</dt><dd>{{ $departamento->updated_at?->format('d/m/Y H:i') }}</dd></div>
    </dl>
@endsection
