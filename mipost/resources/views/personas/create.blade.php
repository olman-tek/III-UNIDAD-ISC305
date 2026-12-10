@extends('layouts.crud')

@section('title', 'Nueva persona')

@section('content')
    <div class="page-heading"><div><p class="muted">Personas</p><h1>Nueva persona</h1></div></div>
    <section class="card">
        <form method="POST" action="{{ route('personas.store') }}">
            @include('personas._form')
        </form>
    </section>
@endsection
