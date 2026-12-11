@extends('layouts.user')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0 overflow-hidden">
                <!-- En-tête avec image de la salle -->
                <div class="room-header position-relative">
                    @if($room->image)
                        <img src="{{ asset('storage/' . $room->image) }}" class="card-img-top img-fluid room-main-image" alt="{{ $room->nom }}">
                    @else
                        <div class="room-placeholder bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                            <i class="fas fa-door-open fa-5x text-muted"></i>
                        </div>
                    @endif
                    <div class="room-badge position-absolute top-20 end-0">
                        @if($room->statut === 'disponible')
                            <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> {{ __('messages.available') }}
                            </span>
                        @elseif($room->statut === 'maintenance')
                            <span class="badge bg-warning px-3 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-tools me-1"></i> {{ __('messages.maintenance') }}
                            </span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">
                                <i class="fas fa-calendar-times me-1"></i> {{ __('messages.reserved') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4 p-lg-5">
                    <!-- Titre et informations principales -->
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h1 class="h2 mb-2">
                                <i class="fas fa-door-open me-2 text-success"></i> {{ $room->nom }}
                            </h1>
                            <div class="text-muted mb-3">
                                <i class="fas fa-map-marker-alt me-1"></i> {{ $room->localisation }}
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="h4 mb-0 text-success">{{ $room->capacite }} <small class="text-muted">personnes</small></div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-5">
                        <h5 class="mb-3 text-success">
                            <i class="fas fa-info-circle me-2"></i> Description
                        </h5>
                        <div class="ps-4">
                            <p class="lead">{{ $room->description_localized }}</p>
                        </div>
                    </div>

                    <!-- Équipements -->
                    <div class="mb-5">
                        <h5 class="mb-3 text-success">
                            <i class="fas fa-tools me-2"></i> Équipements disponibles
                        </h5>
                        <div class="ps-4">
                            @if($room->equipments->count() > 0)
                                <div class="row g-3">
                                    @foreach($room->equipments as $equipment)
                                        <div class="col-md-6 col-lg-4">
                                            <div class="equipment-item p-3 bg-light rounded-3 border">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-tools text-success me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1">{{ $equipment->nom }}</h6>
                                                        <small class="text-muted">
                                                            @if($equipment->pivot->quantité > 1)
                                                                {{ $equipment->pivot->quantité }} disponibles
                                                            @else
                                                                Disponible
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info border-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Aucun équipement spécifique n'est listé pour cette salle.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Informations complémentaires -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <div class="p-4 bg-light rounded-3 h-100">
                                <h5 class="mb-3 text-success">
                                    <i class="fas fa-clock me-2"></i> Horaires d'ouverture
                                </h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><strong>Lundi-Vendredi:</strong> 9h00 - 12h00 & 14:00 - 17:00</li>
                                    <li><strong>Samedi - Dimanche:</strong> Fermé</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-flex flex-wrap gap-3 mt-5 pt-4 border-top">
                        <a href="{{ route('users.room.index') }}" class="btn btn-outline-success rounded-pill px-4">
                            <i class="fas fa-arrow-left me-2"></i> {{ __('messages.back') }}
                        </a>

                        @if($room->statut == 'disponible')
                            <a href="{{ route('users.reservations.create', ['roomId' => $room->id]) }}" class="btn btn-success rounded-pill px-4">
                                <i class="fas fa-calendar-plus me-2"></i> {{ __('messages.reserve') }}
                            </a>
                            <button class="btn btn-outline-secondary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#contactModal">
                                <i class="fas fa-question-circle me-2"></i> Demander des informations
                            </button>
                        @else
                            <button class="btn btn-secondary rounded-pill px-4" disabled>
                                <i class="fas fa-ban me-2"></i> {{ __('messages.unavailable') }}
                            </button>
                            <button class="btn btn-outline-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#availabilityAlertModal">
                                <i class="fas fa-bell me-2"></i> Être alerté de la disponibilité
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de contact -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-dark fw-bold" id="contactModalLabel">
                    <i class="fas fa-question-circle me-2 text-primary"></i>
                    Demande d'informations
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info border-0 rounded-3 mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Question sur la salle :</strong> Posez votre question concernant <strong>"{{ $room->nom }}"</strong>
                </div>
                
                <form>
                    <div class="mb-4">
                        <label for="messageText" class="form-label fw-semibold text-dark">
                            <i class="fas fa-comment me-1"></i>
                            Votre question
                        </label>
                        <textarea 
                            class="form-control border-2" 
                            id="messageText" 
                            rows="4"
                            placeholder="Décrivez votre question concernant cette salle..."
                            style="font-size: 16px; color: #2c3e50;"
                        ></textarea>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill">
                            <i class="fas fa-paper-plane me-2"></i>
                            Envoyer la demande
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'alerte de disponibilité -->
<div class="modal fade" id="availabilityAlertModal" tabindex="-1" aria-labelledby="availabilityAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-dark fw-bold" id="availabilityAlertModalLabel">
                    <i class="fas fa-bell me-2 text-success"></i>
                    Être alerté de la disponibilité
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info border-0 rounded-3 mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Notification automatique :</strong> Nous vous enverrons une notification lorsque <strong>"{{ $room->nom }}"</strong> sera à nouveau disponible.
                </div>
                
                <form>
                    <div class="mb-4">
                        <label for="emailInput" class="form-label fw-semibold text-dark">
                            <i class="fas fa-envelope me-1"></i>
                            Votre adresse email
                        </label>
                        <input 
                            type="email" 
                            class="form-control form-control-lg border-2" 
                            id="emailInput" 
                            value="{{ auth()->user()->email ?? '' }}"
                            placeholder="exemple@ocp.ma"
                            style="font-size: 16px; color: #2c3e50;"
                        >
                        <div class="form-text text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            Votre email sera utilisé uniquement pour cette notification
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg rounded-pill">
                            <i class="fas fa-bell me-2"></i>
                            S'inscrire à l'alerte
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>
                            Annuler
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .room-header {
        height: 300px;
        overflow: hidden;
        background-color: #f8f9fa;
    }

    .room-main-image {
        object-fit: cover;
        width: 100%;
        height: 100%;
        transition: transform 0.3s ease;
    }

    .room-main-image:hover {
        transform: scale(1.03);
    }

    .room-badge {
        transform: translate(-20px, 20px);
    }

    .room-placeholder {
        height: 100%;
        color: #dee2e6;
    }

    .equipment-icon {
        font-size: 1.5rem;
        margin-right: 10px;
        color: #6c757d;
    }

    .equipment-item {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef !important;
    }

    .equipment-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #28a745 !important;
    }

    .equipment-item .fas {
        font-size: 1.2rem;
    }
</style>
@endsection
