@extends('layouts.user')

@section('content')
<div class="container-fluid px-4">

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Présentation --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4 bg-light bg-opacity-75 rounded-4">
                <h4 class="fw-bold mb-2 text-dark">{{ __('dashboard.welcome_title') }}</h4>
                <p class="mb-0">{{ __('dashboard.welcome_text') }}</p>
                <p class="mt-2">{{ __('dashboard.dashboard_info') }}</p>
            </div>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="row g-4 mb-5">
        @php
            $statsCards = [
                ['title' => __('dashboard.total_rooms'), 'value' => $stats['total_rooms'], 'icon' => 'door-open', 'color' => 'primary'],
                ['title' => __('dashboard.available_rooms'), 'value' => $stats['available_rooms'], 'icon' => 'check-circle', 'color' => 'success'],
                ['title' => __('dashboard.maintenance_rooms'), 'value' => $stats['maintenance_rooms'] ?? $stats['maintenance_room'], 'icon' => 'tools', 'color' => 'warning'],
                ['title' => __('dashboard.my_reservations'), 'value' => $stats['user_reservations'], 'icon' => 'user-clock', 'color' => 'info']
            ];
        @endphp

        @foreach($statsCards as $card)
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card h-100 border-0 shadow-sm rounded-4 bg-white bg-opacity-50">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-uppercase text-muted mb-2 small">{{ $card['title'] }}</h6>
                                <h2 class="mb-0 fw-bold">{{ $card['value'] }}</h2>
                            </div>
                            <div class="bg-{{ $card['color'] }}-subtle p-3 rounded-circle">
                                <i class="fas fa-{{ $card['icon'] }} fa-lg text-{{ $card['color'] }}"></i>
                            </div>
                        </div>
                        <div class="progress mt-3" style="height: 4px;">
                            <div class="progress-bar bg-{{ $card['color'] }}" role="progressbar" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Derniers feedbacks --}}
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 bg-white bg-opacity-50">
                <div class="card-header bg-transparent border-0 p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="bg-info-subtle p-3 rounded-circle me-3">
                                <i class="fas fa-comments fa-lg text-info"></i>
                            </div>
                            <div>
                                <h4 class="mb-1 fw-bold text-dark">{{ __('dashboard.latest_feedbacks') }}</h4>
                                <p class="text-dark mb-0 small">Avis récents des utilisateurs</p>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-info-subtle text-info">{{ $latestFeedbacks->count() }} feedbacks</span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if($latestFeedbacks->isEmpty())
                        <div class="text-center py-4">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">{{ __('dashboard.no_feedbacks') }}</p>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($latestFeedbacks as $feedback)
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 border-0 shadow-sm rounded-3 bg-light bg-opacity-75">
                                        <div class="card-body p-4">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div class="flex-grow-1">
                                                    <p class="mb-2 fw-medium">{{ Str::limit($feedback->message, 100) }}</p>
                                                    @if($feedback->rating)
                                                        <div class="mb-2">
                                                            @for ($i = 1; $i <= 5; $i++)
                                                                @if($i <= $feedback->rating)
                                                                    <i class="fas fa-star text-warning"></i>
                                                                @else
                                                                    <i class="far fa-star text-muted"></i>
                                                                @endif
                                                            @endfor
                                                            <span class="ms-2 small text-muted">({{ $feedback->rating }}/5)</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ms-2">
                                                    <span class="badge bg-primary-subtle text-primary small">
                                                        {{ $feedback->created_at->diffForHumans() }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="border-top pt-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary-subtle rounded-circle p-2 me-2">
                                                        <i class="fas fa-user fa-sm text-primary"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <small class="text-muted">
                                                            @if($feedback->name)
                                                                <strong>{{ $feedback->name }}</strong>
                                                            @else
                                                                <em>Utilisateur anonyme</em>
                                                            @endif
                                                            @if($feedback->email)
                                                                <br><span class="small">{{ $feedback->email }}</span>
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

<style>
/* Styles adaptatifs pour le dashboard utilisateur */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.stat-card {
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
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

body.dark-mode .stat-card {
    background-color: #1e1e1e !important;
}

body.dark-mode .stat-card:hover {
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4) !important;
}

body.dark-mode .card h4 {
    color: #ffffff !important;
}

body.dark-mode .card h2 {
    color: #ffffff !important;
}

body.dark-mode .card h6 {
    color: #b0b0b0 !important;
}

body.dark-mode .card p {
    color: #e0e0e0 !important;
}

body.dark-mode .card .text-dark {
    color: #ffffff !important;
}

body.dark-mode .card .text-muted {
    color: #888 !important;
}

/* Correction spécifique pour les fonds en mode sombre */
body.dark-mode .bg-light {
    background-color: #1e1e1e !important;
}

body.dark-mode .bg-white {
    background-color: #1e1e1e !important;
}

body.dark-mode .bg-light.bg-opacity-75 {
    background-color: #1e1e1e !important;
}

body.dark-mode .bg-white.bg-opacity-50 {
    background-color: #1e1e1e !important;
}

/* Style pour les badges en mode sombre */
body.dark-mode .badge.bg-info-subtle {
    background-color: rgba(23, 162, 184, 0.2) !important;
    color: #17a2b8 !important;
}

body.dark-mode .badge.bg-primary-subtle {
    background-color: rgba(13, 110, 253, 0.2) !important;
    color: #0d6efd !important;
}

/* Style pour les icônes en mode sombre */
body.dark-mode .fas.fa-star.text-warning {
    color: #ffc107 !important;
}

body.dark-mode .far.fa-star.text-muted {
    color: #6c757d !important;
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

/* Style pour les progress bars en mode sombre */
body.dark-mode .progress {
    background-color: #2a2a2a !important;
}

body.dark-mode .progress-bar {
    background-color: #4a9eff !important;
}

/* Style pour les bordures en mode sombre */
body.dark-mode .border-top {
    border-color: #444 !important;
}

/* Animation pour les cartes */
.card {
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

/* Responsive design */
@media (max-width: 768px) {
    .card {
        margin-bottom: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
}
</style>
@endsection