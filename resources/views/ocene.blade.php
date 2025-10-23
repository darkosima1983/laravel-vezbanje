@extends('layout')

@section('title', 'Pregled ocena')

@section('content')
<div class="container my-5">
    <h1 class="mb-4 text-center">📘 Pregled ocena</h1>

    <div class="card shadow-lg rounded-4">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>Predmet</th>
                        <th>Ocena</th>
                        <th>Profesor</th>
                        <th>Postavljeno</th>
                        <th>Ažurirano</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ocene as $ocena)
                        <tr>
                            <td>{{ $ocena->predmet }}</td>
                            <td>
                                <span class="badge bg-{{ $ocena->ocena >= 4 ? 'success' : ($ocena->ocena == 3 ? 'warning' : 'danger') }}">
                                    {{ $ocena->ocena }}
                                </span>
                            </td>
                            <td>{{ $ocena->profesor }}</td>
                            <td>{{ optional($ocena->created_at)->format('d.m.Y') }}</td>
                            <td>{{ optional($ocena->updated_at)->format('d.m.Y') }}</td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
