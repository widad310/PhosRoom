@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Modifier la salle : {{ $room->nom }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.rooms.update', $room->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Description -->
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" rows="4" class="form-control" required>{{ old('description', $room->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image actuelle</label><br>
        @if($room->image)
            <img src="{{ asset('storage/' . $room->image) }}" alt="Image salle" style="max-width: 200px;">
        @else
            Pas d'image
        @endif
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Nouvelle image</label>
        <input type="file" name="image" accept="image/*" class="form-control">
        @error('image')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Statut -->
    <div class="mb-3">
        <label for="statut" class="form-label">Statut</label>
        <select name="statut" id="statut" class="form-select" required>
            <option value="disponible" {{ old('statut', $room->statut) == 'disponible' ? 'selected' : '' }}>Disponible</option>
            <option value="reserve" {{ old('statut', $room->statut) == 'reserve' ? 'selected' : '' }}>Réservé</option>
            <option value="en_maintenance" {{ old('statut', $room->statut) == 'en_maintenance' ? 'selected' : '' }}>En maintenance</option>
        </select>
    </div>

    <!-- Équipements -->
    <div class="mb-3">
        <label class="form-label">Équipements</label>
        <div class="row">
            @foreach($equipments as $equipment)
                <div class="col-md-6 col-lg-4 mb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" 
                               name="equipments[]" 
                               value="{{ $equipment->id }}" 
                               id="equipment_{{ $equipment->id }}"
                               {{ in_array($equipment->id, old('equipments', $room->equipments->pluck('id')->toArray())) ? 'checked' : '' }}>
                        <label class="form-check-label" for="equipment_{{ $equipment->id }}">
                            <i class="fas fa-tools me-1"></i>
                            {{ $equipment->nom }}
                            @if($equipment->quantité > 1)
                                <span class="text-muted">({{ $equipment->quantité }} disponibles)</span>
                            @endif
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
        @if($equipments->count() == 0)
            <p class="text-muted">Aucun équipement disponible. <a href="{{ route('admin.equipments.create') }}" class="text-primary">Créer un équipement</a></p>
        @endif
    </div>

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Annuler</a>
</form>

</div>
@endsection

<style>
/* Style pour les checkboxes d'équipements */
.form-check {
    border: 1px solid #e3e6f0;
    border-radius: 0.35rem;
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}

.form-check:hover {
    background-color: #f8f9fc;
    border-color: #4a9eff;
}

.form-check-input:checked + .form-check-label {
    color: #4a9eff;
    font-weight: 600;
}

/* Mode sombre */
body.dark-mode .form-check {
    background-color: #1e1e1e;
    border-color: #444;
    color: #e0e0e0;
}

body.dark-mode .form-check:hover {
    background-color: #2a2a2a;
    border-color: #4a9eff;
}

body.dark-mode .form-check-input:checked + .form-check-label {
    color: #4a9eff;
}

body.dark-mode .text-muted {
    color: #888 !important;
}
</style>
