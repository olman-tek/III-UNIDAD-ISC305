@extends('layouts.crud')

@section('title', 'Persona '.$persona->nombre)

@section('content')
    <div class="page-heading">
        <div><p class="muted">Detalle de persona</p><h1>{{ $persona->nombre }}</h1></div>
        <div class="actions">
            <a class="button" href="{{ route('personas.index') }}">Volver</a>
            <a class="button" href="{{ route('personas.edit', $persona) }}">Editar</a>
            <form method="POST" action="{{ route('personas.destroy', $persona) }}" onsubmit="return confirm('¿Mover esta persona a la papelera?')">
                @csrf
                @method('DELETE')
                <button class="button-danger" type="submit">Eliminar</button>
            </form>
        </div>
    </div>
    <dl class="card details">
        <div><dt>DNI</dt><dd>{{ $persona->dni }}</dd></div>
        <div><dt>Fecha de nacimiento</dt><dd>{{ $persona->fecha_nacimiento?->format('d/m/Y') }}</dd></div>
        <div><dt>Departamento</dt><dd>{{ $persona->departamento?->nombre ?? 'Departamento no disponible' }}</dd></div>
        <div><dt>Creado</dt><dd>{{ $persona->created_at?->format('d/m/Y H:i') }}</dd></div>
        <div><dt>Última actualización</dt><dd>{{ $persona->updated_at?->format('d/m/Y H:i') }}</dd></div>
    </dl>
@endsection
