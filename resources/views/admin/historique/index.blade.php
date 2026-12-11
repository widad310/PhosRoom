@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Historique des réservations passées</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Retour au Dashboard
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-light">
            <i class="fas fa-filter me-2"></i>Filtres
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.historique.index') }}" class="row g-3">
                <div class="col-md-5">
                    <label for="user_filter" class="form-label">Filtrer par utilisateur</label>
                    <input type="text" class="form-control" id="user_filter" name="user_filter" 
                           value="{{ request('user_filter') }}" placeholder="Nom de l'utilisateur">
                </div>
                <div class="col-md-5">
                    <label for="salle_filter" class="form-label">Filtrer par salle</label>
                    <input type="text" class="form-control" id="salle_filter" name="salle_filter" 
                           value="{{ request('salle_filter') }}" placeholder="Nom de la salle">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('admin.historique.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-undo me-1"></i>Réinitialiser
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <span><i class="fas fa-history me-2"></i>Liste des réservations</span>
            <span class="badge bg-primary">{{ $reservations->total() }} réservations</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Salle</th>
                            <th>Utilisateur</th>
                            <th>Date Réservation</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $reservation)
                        <tr>
                            <td>{{ $reservation->id }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $reservation->salle->nom ?? 'Salle inconnue' }}
                                </span>
                            </td>
                            <td>
                                <i class="fas fa-user me-1"></i>
                                {{ $reservation->utilisateur ? ($reservation->utilisateur->prenom . ' ' . $reservation->utilisateur->nom) : 'N/A' }}
                                </td>
                            <td>{{ \Carbon\Carbon::parse($reservation->date_demande)->format('d/m/Y') }}</td>
                            </td>
                            <td>
                                @if($reservation->statut === 'confirmée')
                                    <span class="badge bg-success">Acceptée</span>
                                @elseif($reservation->statut === 'refusee')
                                    <span class="badge bg-danger">annulée</span>
                                @else
                                    <span class="badge bg-warning">En attente</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-calendar-times fa-2x mb-3 text-muted"></i>
                                <p class="mb-0">Aucune réservation trouvée</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($reservations->hasPages())
        <div class="card-footer bg-light">
            {{ $reservations->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<style>
/* Styles adaptatifs pour l'historique */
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

body.dark-mode h2 {
    color: #ffffff !important;
}

body.dark-mode .btn-outline-primary {
    color: #4a9eff !important;
    border-color: #4a9eff !important;
}

body.dark-mode .btn-outline-primary:hover {
    background-color: #4a9eff !important;
    color: #ffffff !important;
}

body.dark-mode .btn-outline-secondary {
    color: #6c757d !important;
    border-color: #6c757d !important;
}

body.dark-mode .btn-outline-secondary:hover {
    background-color: #6c757d !important;
    color: #ffffff !important;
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

body.dark-mode input,
body.dark-mode select {
    background-color: #2a2a2a !important;
    color: #ffffff !important;
    border-color: #555 !important;
}

body.dark-mode input:focus,
body.dark-mode select:focus {
    background-color: #333 !important;
    color: #ffffff !important;
    border-color: #4a9eff !important;
    box-shadow: 0 0 0 0.2rem rgba(74, 158, 255, 0.25) !important;
}

body.dark-mode input::placeholder {
    color: #888 !important;
}

body.dark-mode .table {
    background-color: #1e1e1e !important;
    color: #e0e0e0 !important;
}

body.dark-mode .table thead {
    background-color: #2a2a2a !important;
}

body.dark-mode .table tbody {
    background-color: #1e1e1e !important;
}

body.dark-mode .table tr {
    background-color: #1e1e1e !important;
    color: #e0e0e0 !important;
    border-color: #444 !important;
}

body.dark-mode .table tr:hover {
    background-color: #2a2a2a !important;
}

body.dark-mode .table th,
body.dark-mode .table td {
    border-color: #444 !important;
    color: #e0e0e0 !important;
}

body.dark-mode .text-muted {
    color: #888 !important;
}

body.dark-mode .form-label {
    color: #b0b0b0 !important;
}

/* Style pour les badges en mode sombre */
body.dark-mode .badge.bg-success {
    background-color: #28a745 !important;
    color: #ffffff !important;
}

body.dark-mode .badge.bg-danger {
    background-color: #dc3545 !important;
    color: #ffffff !important;
}

body.dark-mode .badge.bg-warning {
    background-color: #ffc107 !important;
    color: #000000 !important;
}

body.dark-mode .badge.bg-info {
    background-color: #17a2b8 !important;
    color: #ffffff !important;
}

body.dark-mode .badge.bg-primary {
    background-color: #4a9eff !important;
    color: #ffffff !important;
}

/* Style pour les icônes en mode sombre */
body.dark-mode .fas {
    color: #888 !important;
}
</style>
@endsection