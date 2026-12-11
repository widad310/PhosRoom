@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <!-- En-tête amélioré -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Détails de la réservation</h1>
            <p class="text-muted small mb-0">ID: #{{ $reservation->id }}</p>
        </div>
        <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-primary rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="row g-4">
        <!-- Colonne principale (70% de largeur) -->
        <div class="col-lg-8">
            <!-- Carte Informations principales - Version compacte -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-info-circle me-2"></i>Informations principales
                    </h5>
                    <span class="badge bg-primary rounded-pill">#{{ $reservation->id }}</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="mb-0">
                                <dt class="small text-muted mb-1">Nom</dt>
                                <dd class="mb-3 fs-5">{{ $reservation->nom }}</dd>
                                
                                <dt class="small text-muted mb-1">Utilisateur</dt>
                                <dd class="mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-user-circle text-muted"></i>
                                        </div>
                                        <div class="flex-grow-1 ms-2">
                                            <span class="d-block">{{ $reservation->utilisateur->nom  }} {{ $reservation->utilisateur->prenom  }}</span>
                                            <small class="text-muted">{{ $reservation->utilisateur->email ?? '' }}</small>
                                        </div>
                                    </div>
                                </dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="mb-0">
                                <dt class="small text-muted mb-1">Date demande</dt>
                                <dd class="mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="far fa-calendar-alt text-muted me-2"></i>
                                        <div>
                                            <span class="d-block">{{ \Carbon\Carbon::parse($reservation->date_demande)->isoFormat('LL') }}</span>
                                        </div>
                                    </div>
                                </dd>
                                
                                <dt class="small text-muted mb-1">Statut</dt>
                                <dd class="mb-0">
                                    <span class="badge rounded-pill py-2 px-3 d-inline-flex align-items-center
                                        @if($reservation->statut === 'confirmée') bg-success-light text-success
                                        @elseif($reservation->statut === 'annulée') bg-danger-light text-danger
                                        @elseif($reservation->statut === 'en attente') bg-warning-light text-warning-dark
                                        @else bg-secondary @endif">
                                        <i class="fas 
                                            @if($reservation->statut === 'confirmée') fa-check-circle me-1
                                            @elseif($reservation->statut === 'annulée') fa-times-circle me-1
                                            @elseif($reservation->statut === 'en attente') fa-clock me-1
                                            @endif"></i>
                                        {{ ucfirst($reservation->statut) }}
                                        </i>
                                    </span>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte Salle + Durée combinée -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-door-open me-2"></i>Détails de la réservation
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0 text-primary">
                                    <i class="fas fa-map-marker-alt fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">Salle</h6>
                                    <p class="mb-0 fs-5 fw-semibold">{{ $reservation->salle->nom ?? 'Non spécifiée' }}</p>
                                    <small class="text-muted">Capacité: {{ $reservation->salle->capacite ?? 'N/A' }} personnes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0 text-primary">
                                    <i class="far fa-clock fa-lg"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="text-muted small mb-1">Durée</h6>
                                    <p class="mb-0 fs-5 fw-semibold">
                                        @if($reservation->duree_type === 'plus' && $reservation->duree)
                                            {{ $reservation->duree }} jours
                                        @else
                                            {{ $reservation->duree_type ?? 'Non spécifié' }}
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
    <div class="d-flex mb-3">
        <div class="flex-shrink-0 text-primary">
            <i class="fas fa-users fa-lg"></i>
        </div>
        <div class="flex-grow-1 ms-3">
            <h6 class="text-muted small mb-1">Participants</h6>
            <p class="mb-0 fs-5 fw-semibold">
                {{ $reservation->nbr_participants }} personnes{{ $reservation->nbr_participants > 1 ? 's' : '' }}
            </p>
        </div>
    </div>
</div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carte Motif + Services combinés -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-clipboard-list me-2"></i>Demandes spécifiques
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-muted small mb-2">Motif</h6>
                        <div class="p-3 bg-light rounded">
                            <p class="mb-0">{{ $reservation->motif }}</p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted small mb-2">Services</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0">
                                    <span class="d-flex align-items-center">
                                        <i class="fas fa-utensils text-muted me-2"></i>
                                        Pause déjeuner
                                    </span>
                                    <span class="badge bg-{{ $reservation->pause_dejeuner ? 'success-light text-success' : 'secondary-light text-muted' }}">
                                        {{ $reservation->pause_dejeuner ? 'Inclus' : 'Non inclus' }}
                                    </span>
                                </li>
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center border-0">
                                    <span class="d-flex align-items-center">
                                        <i class="fas fa-coffee text-muted me-2"></i>
                                        Pause thé
                                    </span>
                                    <span class="badge bg-{{ $reservation->pause_the ? 'success-light text-success' : 'secondary-light text-muted' }}">
                                        {{ $reservation->pause_the ? 'Inclus' : 'Non inclus' }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Section Équipements demandés -->
                    <div class="mt-4">
                        <h6 class="text-muted small mb-2">Équipements demandés</h6>
                        @if($reservation->equipements)
                            <div class="p-3 bg-light rounded">
                                @php $equipmentNames = explode(', ', $reservation->equipements); @endphp
                                @foreach($equipmentNames as $equipmentName)
                                    <span class="badge bg-info text-white me-2 mb-2">
                                        <i class="fas fa-tools me-1"></i>
                                        {{ trim($equipmentName) }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <div class="p-3 bg-light rounded">
                                <span class="text-muted">Aucun équipement spécifique demandé</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne latérale (30% de largeur) -->
        <div class="col-lg-4">
            <!-- Carte Métadonnées -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-database me-2"></i>Métadonnées
                    </h5>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt class="small text-muted mb-1">Créé le</dt>
                        <dd class="mb-3">
                            <div class="d-flex align-items-center">
                                <i class="far fa-calendar-plus text-muted me-2"></i>
                                <span>{{ $reservation->created_at->format('d/m/Y à H:i') }}</span>
                            </div>
                        </dd>
                        
                        <dt class="small text-muted mb-1">Modifié le</dt>
                        <dd class="mb-0">
                            <div class="d-flex align-items-center">
                                <i class="far fa-edit text-muted me-2"></i>
                                <span>{{ $reservation->updated_at->format('d/m/Y à H:i') }}</span>
                            </div>
                        </dd>
                    </dl>
                </div>
                <!-- Carte Modification du statut -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-light border-bottom">
        <h5 class="mb-0 text-primary">
            <i class="fas fa-exchange-alt me-2"></i>Changer le statut
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.reservations.updateStatut', $reservation->id) }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label for="statut" class="form-label">Nouveau statut</label>
                <select class="form-select" id="statut" name="statut" required>
                    <option value="en attente" {{ $reservation->statut === 'en attente' ? 'selected' : '' }}>En attente</option>
                    <option value="confirmée" {{ $reservation->statut === 'confirmée' ? 'selected' : '' }}>Confirmée</option>
                    <option value="annulée" {{ $reservation->statut === 'annulée' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-save me-1"></i> Mettre à jour
            </button>
        </form>
    </div>
</div>

            </div>

            <!-- Carte Notes -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0 text-primary">
                        <i class="fas fa-sticky-note me-2"></i>Notes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light mb-0">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <span class="small">Aucune note supplémentaire pour cette réservation.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-success-light { background-color: #e6f7ee; }
    .bg-danger-light { background-color: #fde8e8; }
    .bg-warning-light { background-color: #fff8e6; }
    .bg-secondary-light { background-color: #f8f9fa; }
    .text-warning-dark { color: #856404; }
    .card-header { background-color: #f8fafc !important; }
</style>
@endpush