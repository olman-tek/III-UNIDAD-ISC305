@extends('layouts.crud')

@section('title', 'Editar persona')

@section('content')
    <div class="page-heading"><div><p class="muted">Personas</p><h1>Editar persona</h1></div></div>
    <section class="card">
        <form method="POST" action="{{ route('personas.update', $persona) }}">
            @include('personas._form')
        </form>
    </section>
@endsection
