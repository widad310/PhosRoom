@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des Réservations</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Retour au Dashboard
        </a>
        
    </div>

    @forelse($reservations as $reservation)
        <div class="card shadow-sm mb-4 p-4 border-0" style="background-color:#fff;">
            <div class="d-flex justify-content-between align-items-start">
                <!-- Avatar & Titre -->
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light text-secondary fw-bold d-flex justify-content-center align-items-center me-3" style="width:48px; height:48px;">
                        {{ strtoupper(substr($reservation->utilisateur->prenom ?? 'J', 0, 1)) }}{{ strtoupper(substr($reservation->utilisateur->nom ?? 'D', 0, 1)) }}
                    </div>
                    <div>
                        <h5 class="mb-1 fw-semibold"> {{ $reservation->motif }} {{ $reservation->nom }}</h5>
                        <span class="badge {{ $reservation->statut === 'confirmée' ? 'bg-success' : ($reservation->statut === 'annulée' ? 'bg-danger' : 'bg-warning text-dark') }}">
                            {{ ucfirst($reservation->statut) }}
                        </span>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.reservations.show', $reservation->id) }}" class="btn btn-outline-dark btn-sm" title="Modifier">
                        <i class="fas fa-pen"></i>
                    </a>
                    
                </div>
            </div>

            <!-- Détails -->
            <div class="row mt-3 text-muted">
                <div class="col-md-6 d-flex align-items-center mb-2">
                    <i class="fas fa-building me-2"></i> {{ $reservation->salle->nom  }}
                </div>
                <div class="col-md-6 d-flex align-items-center mb-2">
                    <i class="fas fa-calendar-alt me-2"></i> {{ \Carbon\Carbon::parse($reservation->date_demande)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                </div>
                <div class="col-md-6 d-flex align-items-center mb-2">
                    <i class="fas fa-user me-2"></i> {{ $reservation->utilisateur->nom }} {{ $reservation->utilisateur->prenom }}
                </div>
                
                
                <div class="col-md-6 d-flex align-items-center mb-2">
                    <i class="fas fa-plus-circle me-2"></i> Créé le {{ \Carbon\Carbon::parse($reservation->created_at)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                </div>
                <div class="col-md-6 d-flex align-items-center mb-2">
                    <i class="fas fa-users me-2"></i> {{ $reservation->nbr_participants }} participant{{ $reservation->nbr_participants > 1 ? 's' : '' }}
                </div>
                
                <!-- Équipements demandés -->
                <div class="col-12 mb-2">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-tools me-2 mt-1"></i>
                        <div class="flex-grow-1">
                            <strong class="text-muted small">Équipements demandés :</strong>
                            @if($reservation->equipements)
                                <div class="mt-1">
                                    @php $equipmentNames = explode(', ', $reservation->equipements); @endphp
                                    @foreach($equipmentNames as $equipmentName)
                                        <span class="badge bg-info text-white me-1 mb-1" style="font-size: 0.75rem;">
                                            <i class="fas fa-tools me-1"></i>
                                            {{ trim($equipmentName) }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted small">Aucun équipement spécifique</span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @empty
        <div class="alert alert-info">Aucune réservation trouvée.</div>
    @endforelse

    {{ $reservations->links() }}
</div>

<style>
/* Styles adaptatifs pour les réservations */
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

body.dark-mode .card h5 {
    color: #ffffff !important;
}

body.dark-mode .card .text-muted {
    color: #b0b0b0 !important;
}

body.dark-mode .card .fas {
    color: #888 !important;
}

body.dark-mode .alert {
    background-color: #1e1e1e !important;
    border-color: #444 !important;
    color: #e0e0e0 !important;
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

/* Style pour les boutons outline en mode sombre */
body.dark-mode .btn-outline-dark {
    color: #e0e0e0 !important;
    border-color: #e0e0e0 !important;
}

body.dark-mode .btn-outline-dark:hover {
    background-color: #e0e0e0 !important;
    color: #1a1a1a !important;
}
</style>
@endsection


