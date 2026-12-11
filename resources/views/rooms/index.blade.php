@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <h2>Liste des salles</h2>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-success mb-3">Ajouter une salle</a>

        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Capacité</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                <tr>
                    <td>{{ $room->name }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>{{ $room->is_active ? 'Disponible' : 'Indisponible' }}</td>
                    <td>
                        <a href="{{ route('admin.rooms.edit', $room->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
@push('styles')
<style>
    body.dark-mode {
        background-color: #121212 !important;
        color: #e0e0e0 !important;
    }

    body.dark-mode .card {
        background-color: #1e1e1e !important;
        border-color: #333 !important;
        color: #e0e0e0 !important;
    }

    body.dark-mode .card-header,
    body.dark-mode .card-footer {
        background-color: #292929 !important;
        color: #ccc !important;
    }

    body.dark-mode .btn {
        background-color: transparent !important;
        color: #ddd !important;
        border-color: #555 !important;
    }

    body.dark-mode a {
        color: #9ecbff !important;
    }

    body.dark-mode table,
    body.dark-mode thead,
    body.dark-mode tbody,
    body.dark-mode tr,
    body.dark-mode th,
    body.dark-mode td {
        color: #e0e0e0 !important;
        border-color: #444 !important;
    }

    body.dark-mode .list-group-item {
        background-color: #222 !important;
        color: #ddd !important;
        border-color: #333 !important;
    }
</style>
@endpush
