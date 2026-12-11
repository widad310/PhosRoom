@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Gestion des Équipements</h1>
        <a href="{{ route('admin.equipments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Ajouter un équipement
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Barre de recherche -->
    <div class="card shadow-sm mb-4 search-card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.equipments.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label for="search" class="form-label">
                        <i class="fas fa-search me-2"></i>Rechercher par nom
                    </label>
                    <input type="text" 
                           class="form-control" 
                           id="search" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Ex: Projecteur, Tableau blanc...">
                </div>
                <div class="col-md-3">
                    <label for="quantity_filter" class="form-label">
                        <i class="fas fa-filter me-2"></i>Quantité
                    </label>
                    <select class="form-select" id="quantity_filter" name="quantity_filter">
                        <option value="">Toutes les quantités</option>
                        <option value="1" {{ request('quantity_filter') == '1' ? 'selected' : '' }}>1 disponible</option>
                        <option value="2-5" {{ request('quantity_filter') == '2-5' ? 'selected' : '' }}>2-5 disponibles</option>
                        <option value="5+" {{ request('quantity_filter') == '5+' ? 'selected' : '' }}>5+ disponibles</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-search me-2"></i>Rechercher
                    </button>
                    <a href="{{ route('admin.equipments.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Résultats de recherche -->
    @if(request('search') || request('quantity_filter'))
        <div class="alert alert-info mb-4">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Résultats de recherche :</strong> 
            {{ $equipments->count() }} équipement(s) trouvé(s)
            @if(request('search'))
                pour "{{ request('search') }}"
            @endif
        </div>
    @endif

    <div class="row g-4">
        @forelse($equipments as $equipment)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $equipment->nom }}</h5>
                    <span class="badge bg-primary">{{ $equipment->quantité }}</span>
                </div>
                <div class="card-body">
                    <p class="card-text">{{ $equipment->description ?? 'Aucune description' }}</p>
                    <div class="mt-3">
                        <strong>Quantité disponible :</strong> {{ $equipment->quantité }}
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.equipments.edit', $equipment->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit me-1"></i> Modifier
                        </a>
                        <form action="{{ route('admin.equipments.destroy', $equipment->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet équipement ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash me-1"></i> Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun équipement trouvé</h5>
                <p class="text-muted">Commencez par ajouter des équipements pour les salles.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<style>
/* Styles adaptatifs pour les équipements */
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

body.dark-mode .card-footer {
    background-color: #1e1e1e !important;
    border-color: #444 !important;
}

body.dark-mode h1 {
    color: #ffffff !important;
}

body.dark-mode .card h5 {
    color: #ffffff !important;
}

body.dark-mode .card-text {
    color: #b0b0b0 !important;
}

body.dark-mode .text-muted {
    color: #888 !important;
}

/* Style pour les badges en mode sombre */
body.dark-mode .badge.bg-primary {
    background-color: #4a9eff !important;
    color: #ffffff !important;
}

/* Style pour les boutons en mode sombre */
body.dark-mode .btn-outline-primary {
    color: #4a9eff !important;
    border-color: #4a9eff !important;
}

body.dark-mode .btn-outline-primary:hover {
    background-color: #4a9eff !important;
    color: #ffffff !important;
}

body.dark-mode .btn-outline-danger {
    color: #dc3545 !important;
    border-color: #dc3545 !important;
}

body.dark-mode .btn-outline-danger:hover {
    background-color: #dc3545 !important;
    color: #ffffff !important;
}

/* Style pour les alertes en mode sombre */
body.dark-mode .alert {
    background-color: #1e1e1e !important;
    border-color: #444 !important;
    color: #e0e0e0 !important;
}

body.dark-mode .alert-success {
    background-color: rgba(25, 135, 84, 0.2) !important;
    border-color: #198754 !important;
    color: #75b798 !important;
}

/* Styles pour la barre de recherche */
.search-card {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 1px solid #dee2e6;
}

body.dark-mode .search-card {
    background: linear-gradient(135deg, #2a2a2a 0%, #1e1e1e 100%) !important;
    border-color: #444 !important;
}

.search-card .form-control:focus,
.search-card .form-select:focus {
    border-color: #009640;
    box-shadow: 0 0 0 0.2rem rgba(0, 150, 64, 0.25);
}

.search-card .btn-primary {
    background-color: #009640;
    border-color: #009640;
}

.search-card .btn-primary:hover {
    background-color: #007a33;
    border-color: #007a33;
}

/* Animation pour les résultats */
.alert-info {
    animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
@endsection 