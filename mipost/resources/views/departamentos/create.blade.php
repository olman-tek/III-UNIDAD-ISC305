@extends('layouts.crud')

@section('title', 'Nuevo departamento')

@section('content')
    <div class="page-heading"><div><p class="muted">Departamentos</p><h1>Nuevo departamento</h1></div></div>
    <section class="card">
        <form method="POST" action="{{ route('departamentos.store') }}">
            @include('departamentos._form')
        </form>
    </section>
@endsection
