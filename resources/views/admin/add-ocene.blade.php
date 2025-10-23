@extends('layout')

@section('title', 'Dodaj predmet i ocenu')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Dodaj predmet i ocenu</h2>

    <form action="/admin/send-ocene" method="POST">
        @csrf

        {{-- Predmet --}}
        <div class="mb-3">
            <label for="predmet" class="form-label">Predmet</label>
            <input type="text" class="form-control" id="predmet" name="predmet" placeholder="Npr. Matematika" required>
        </div>

        {{-- Ocena --}}
        <div class="mb-3">
            <label for="ocena" class="form-label">Ocena</label>
            <input type="number" class="form-control" id="ocena" name="ocena" placeholder="1-5" required>
        </div>

        {{-- Profesor --}}
        <div class="mb-3">
            <label for="profesor" class="form-label">Profesor</label>
            <input type="text" class="form-control" id="profesor" name="profesor" placeholder="Npr. Petrović" required>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary">Sačuvaj ocenu</button>
    </form>
</div>
@endsection
