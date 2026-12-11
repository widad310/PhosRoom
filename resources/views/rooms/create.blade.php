@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <h2>Ajouter une salle</h2>
        <form action="{{ route('admin.rooms.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nom de la salle</label>
                <input type="text" name="name" class="form-control" required />
            </div>
            <div class="mb-3">
                <label>Capacité</label>
                <input type="number" name="capacity" class="form-control" required />
            </div>
            <div class="mb-3">
                <label>Statut</label>
                <select name="is_active" class="form-control">
                    <option value="1">Disponible</option>
                    <option value="0">Indisponible</option>
                </select>
            </div>
            <button class="btn btn-success">Créer</button>
        </form>
    </div>
@endsection
