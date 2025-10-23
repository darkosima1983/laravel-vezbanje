@extends('layout')

@section('title', 'Dobrodošli na školski portal')

@section('content')
<div class="container text-center py-5">
    <h1 class="mb-4">Dobrodošli na školski portal</h1>
    <p class="lead mb-5">Pregledajte ocene, obaveštenja i novosti iz sveta obrazovanja.</p>
    <img src="{{ asset('images/skola.webp') }}"
         class="img-fluid rounded shadow" alt="Školska učionica">
</div>
@endsection
