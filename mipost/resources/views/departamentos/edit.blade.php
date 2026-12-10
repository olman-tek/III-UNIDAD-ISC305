@extends('layouts.crud')

@section('title', 'Editar departamento')

@section('content')
    <div class="page-heading"><div><p class="muted">Departamentos</p><h1>Editar departamento</h1></div></div>
    <section class="card">
        <form method="POST" action="{{ route('departamentos.update', $departamento) }}">
            @include('departamentos._form')
        </form>
    </section>
@endsection
