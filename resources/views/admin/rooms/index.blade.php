@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="h3 mb-4 text-gray-800">Gestion des salles</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filtres -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h5 class="mb-0">Filtres de recherche</h5>
        </div>
        <div class="card-body">
            <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.rooms.index') }}">
                <div class="col-md-4">
                    <label for="search" class="form-label">Recherche par nom</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nom de la salle...">
                </div>
                <div class="col-md-3">
                    <label for="statut" class="form-label">Statut</label>
                    <select class="form-select" id="statut" name="statut">
                        <option value="">Tous</option>
                        @foreach(['disponible', 'reserve', 'en_maintenance'] as $statut)
                            <option value="{{ $statut }}" {{ request('statut') === $statut ? 'selected' : '' }}>
                                @switch($statut)
                                    @case('disponible') Disponible @break
                                    @case('reserve') Occupé @break
                                    @case('en_maintenance') Maintenance @break
                                @endswitch
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-filter me-2"></i> Filtrer
                    </button>
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary flex-grow-1">
                        <i class="fas fa-redo me-2"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Liste des salles -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($rooms as $room)
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $room->nom }}</h5>
                    <span class="text-muted" style="font-size: 0.9rem;">({{ $room->capacite }} personnes)</span>
                </div>
                <div class="card-body d-flex flex-column">
                    @if(!empty($room->description))
                        <p class="mb-3">
                            <strong>Description :</strong><br>
                            {{ $room->description }}
                        </p>
                    @endif

                    <p class="mb-2">
                        <strong>Statut :</strong>
                        @if($room->statut === 'disponible')
                            <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Disponible</span>
                        @elseif($room->statut === 'reserve')
                            <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Occupé</span>
                        @else
                            <span class="badge bg-danger"><i class="fas fa-tools me-1"></i>Maintenance</span>
                        @endif
                    </p>
                    @if(!empty($room->localisation))
                    <p class="mb-0 text-muted"><i class="fas fa-map-marker-alt me-1"></i>{{ $room->localisation }}</p>
                    @endif

                    <!-- Section Équipements -->
                    <div class="mt-3">
                        <strong class="text-primary">Équipements :</strong>
                        @if($room->equipments->count() > 0)
                            <div class="mt-2">
                                @foreach($room->equipments as $equipment)
                                    <span class="badge bg-info me-1 mb-1">
                                        <i class="fas fa-tools me-1"></i>
                                        {{ $equipment->nom }}
                                        @if($equipment->pivot->quantité > 1)
                            ({{ $equipment->pivot->quantité }})
                                        @endif
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted small mb-0">Aucun équipement assigné</p>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit me-1"></i> Modifier
                        </a>
                        <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette salle ?');">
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
                <i class="fas fa-door-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucune salle trouvée</h5>
                <p class="text-muted">Aucune salle ne correspond à vos critères de recherche.</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($rooms->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $rooms->links() }}
    </div>
    @endif
</div>

<style>
/* Styles adaptatifs pour les salles */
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

body.dark-mode input,
body.dark-mode select,
body.dark-mode textarea {
    background-color: #2a2a2a !important;
    color: #ffffff !important;
    border-color: #555 !important;
}

body.dark-mode input:focus,
body.dark-mode select:focus,
body.dark-mode textarea:focus {
    background-color: #333 !important;
    color: #ffffff !important;
    border-color: #4a9eff !important;
    box-shadow: 0 0 0 0.2rem rgba(74, 158, 255, 0.25) !important;
}

body.dark-mode input::placeholder {
    color: #888 !important;
}

/* Style pour les badges en mode sombre */
body.dark-mode .badge.bg-success {
    background-color: #28a745 !important;
    color: #ffffff !important;
}

body.dark-mode .badge.bg-warning {
    background-color: #ffc107 !important;
    color: #000000 !important;
}

body.dark-mode .badge.bg-danger {
    background-color: #dc3545 !important;
    color: #ffffff !important;
}

body.dark-mode .badge.bg-info {
    background-color: #17a2b8 !important;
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

/* Style pour les icônes en mode sombre */
body.dark-mode .fas {
    color: #888 !important;
}

/* Style pour le texte muted en mode sombre */
body.dark-mode .text-muted {
    color: #888 !important;
}

/* Style pour les labels en mode sombre */
body.dark-mode .form-label {
    color: #b0b0b0 !important;
}

/* Style pour le texte primary en mode sombre */
body.dark-mode .text-primary {
    color: #4a9eff !important;
}
</style>
@endsection
