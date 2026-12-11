@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <h2>Modifier la salle</h2>
        <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label>Nom de la salle</label>
                <input type="text" name="name" value="{{ $room->name }}" class="form-control" required />
            </div>
            <div class="mb-3">
                <label>Capacité</label>
                <input type="number" name="capacity" value="{{ $room->capacity }}" class="form-control" required />
            </div>
            <div class="mb-3">
                <label>Statut</label>
                <select name="is_active" class="form-control">
                    <option value="1" {{ $room->is_active ? 'selected' : '' }}>Disponible</option>
                    <option value="0" {{ !$room->is_active ? 'selected' : '' }}>Indisponible</option>
                </select>
            </div>
            <button class="btn btn-primary">Mettre à jour</button>
        </form>
    </div>
@endsection
