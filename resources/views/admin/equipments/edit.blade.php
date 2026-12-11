@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Modifier l'Équipement</h1>
        <a href="{{ route('admin.equipments.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Retour à la liste
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">Modifier : {{ $equipment->nom }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.equipments.update', $equipment->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom de l'équipement *</label>
                            <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                                   id="nom" name="nom" value="{{ old('nom', $equipment->nom) }}" required>
                            @error('nom')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $equipment->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                                            <label for="quantité" class="form-label">Quantité disponible</label>
                <input type="number" class="form-control @error('quantité') is-invalid @enderror"
                id="quantité" name="quantité" value="{{ old('quantité', $equipment->quantité) }}" min="1">
                @error('quantité')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.equipments.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Styles adaptatifs pour le formulaire d'équipement */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

/* Mode sombre conditionnel */
body.dark-mode .card {
    background-color: #1e1e1e !important;
    border-color: #444 !important;
    color: #e0e0e0 !important;
}

body.dark-mode .card:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3) !important;
    border-color: #555 !important;
}

body.dark-mode .card-header {
    background-color: #1e1e1e !important;
    border-color: #444 !important;
    color: #e0e0e0 !important;
}

body.dark-mode h1 {
    color: #ffffff !important;
}

body.dark-mode .card h5 {
    color: #ffffff !important;
}

body.dark-mode .form-label {
    color: #b0b0b0 !important;
}

body.dark-mode .form-control {
    background-color: #2a2a2a !important;
    color: #ffffff !important;
    border-color: #555 !important;
}

body.dark-mode .form-control:focus {
    background-color: #333 !important;
    color: #ffffff !important;
    border-color: #4a9eff !important;
    box-shadow: 0 0 0 0.2rem rgba(74, 158, 255, 0.25) !important;
}

body.dark-mode .form-control.is-invalid {
    border-color: #dc3545 !important;
}

body.dark-mode .invalid-feedback {
    color: #ff6b6b !important;
}

/* Style pour les boutons en mode sombre */
body.dark-mode .btn-outline-secondary {
    color: #6c757d !important;
    border-color: #6c757d !important;
}

body.dark-mode .btn-outline-secondary:hover {
    background-color: #6c757d !important;
    color: #ffffff !important;
}

body.dark-mode .btn-primary {
    background-color: #4a9eff !important;
    border-color: #4a9eff !important;
}

body.dark-mode .btn-primary:hover {
    background-color: #3a8eef !important;
    border-color: #3a8eef !important;
}
</style>
@endsection 