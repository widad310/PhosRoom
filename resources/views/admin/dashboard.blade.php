@extends('layouts.admin')

@section('content')
    <!-- Cartes de statistiques -->
    <div class="row mb-5 g-4">
        <!-- Utilisateurs -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-primary border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted fw-semibold small">{{ __('messages.users') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($userCount) }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.users.index') }}" class="text-decoration-none small fw-medium">
                            <span>{{ __('messages.view_all_users') }}</span>
                            <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Salles -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-success border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted fw-semibold small">{{ __('messages.rooms') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($roomCount) }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="fas fa-door-open fa-2x text-success"></i>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.rooms.index') }}" class="text-decoration-none small fw-medium">
                            <span>{{ __('messages.manage_rooms') }}</span>
                            <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Réservations -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-info border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted fw-semibold small">{{ __('messages.reservations_7_days') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ $reservationsLast7DaysCount }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="fas fa-calendar-check fa-2x text-info"></i>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.reservations.index') }}" class="text-decoration-none small fw-medium">
                            <span>{{ __('messages.view_reservations') }}</span>
                            <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-start border-warning border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-muted fw-semibold small">{{ __('messages.history') }}</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($historyCount) }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="fas fa-history fa-2x text-warning"></i>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.historique.index') }}" class="text-decoration-none small fw-medium">
                            <span>{{ __('messages.view_history') }}</span>
                            <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deux colonnes : Réservations récentes + Graphique -->
    <div class="row">
        <!-- Réservations récentes -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-4 text-secondary">
                        <i class="fas fa-calendar-alt me-2"></i>
                        {{ __('messages.latest_reservations') }}
                    </h5>

                    @forelse ($reservations as $reservation)
                        <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded" style="background-color: #f9fafb;">
                            <div>
                                <div class="fw-semibold mb-1 text-dark">
                                    {{ $reservation->salle->nom ?? 'Salle inconnue' }}
                                </div>
                                <small class="text-muted">
                                    {{ $reservation->utilisateur->nom ?? 'Utilisateur inconnu' }} • {{ $reservation->date_demande }} 
                                </small>
                            </div>
                            @php
                                $statut = strtolower($reservation->statut);
                                $badgeClass = match($statut) {
                                    'confirmée', 'confirmed' => 'bg-success text-white',
                                    'en attente', 'pending' => 'bg-secondary text-white',
                                    'annulée', 'canceled' => 'bg-danger text-white',
                                    default => 'bg-secondary text-white',
                                };
                                $label = match($statut) {
                                    'confirmée', 'confirmed' => __('messages.confirmed'),
                                    'en attente', 'pending' => __('messages.pending'),
                                    'annulée', 'canceled' => __('messages.canceled'),
                                    default => ucfirst($statut),
                                };
                            @endphp
                            <span class="badge px-3 py-2 rounded-pill {{ $badgeClass }}" style="font-size: 0.75rem;">
                                {{ $label }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">
                            Aucune réservation récente
                        </div>
                    @endforelse
                </div>
                <div class="card-footer bg-white border-top text-end py-2">
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-sm btn-link px-0 fw-medium text-primary">
                        Voir tout →
                    </a>
                </div>
            </div>
        </div>

        <!-- Graphique -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-bold text-primary">{{ __('messages.reservations_per_room_month') }}</h6>
                </div>
                <div class="card-body" style="height: 300px;">
                    <canvas id="statsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    /* Styles adaptatifs pour le dashboard */
    .card {
        border: none;
        border-radius: 0.75rem;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
        background-color: rgba(255, 255, 255, 0.12);
        backdrop-filter: saturate(180%) blur(10px);
        -webkit-backdrop-filter: saturate(180%) blur(10px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        color: #2c3e50;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
        background-color: rgba(255, 255, 255, 0.18);
    }

    .border-start {
        border-left-width: 4px !important;
        border-left-style: solid;
    }

    /* Mode sombre conditionnel */
    body.dark-mode .card {
        background-color: #1e1e1e !important;
        border-color: #444 !important;
        color: #e0e0e0 !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3) !important;
    }

    body.dark-mode .card:hover {
        background-color: #2a2a2a !important;
        box-shadow: 0 12px 30px rgba(0,0,0,0.4) !important;
    }

    body.dark-mode .card h3 {
        color: #ffffff !important;
    }

    body.dark-mode .card h6 {
        color: #b0b0b0 !important;
    }

    body.dark-mode .card-footer {
        background-color: #1e1e1e !important;
        border-color: #444 !important;
    }

    body.dark-mode .card-header {
        background-color: #1e1e1e !important;
        border-color: #444 !important;
        color: #e0e0e0 !important;
    }

    /* Liens avec un effet subtil */
    a.text-decoration-none:hover,
    a.text-decoration-none:focus {
        text-decoration: underline;
        color: #1d3557 !important;
    }

    body.dark-mode a.text-decoration-none:hover,
    body.dark-mode a.text-decoration-none:focus {
        color: #4a9eff !important;
    }

    /* Animation pour les icônes */
    .card .fas {
        transition: transform 0.3s ease;
    }

    .card:hover .fas {
        transform: scale(1.1);
    }

    /* Badges avec des couleurs plus vives */
    .badge.bg-success {
        background-color: #28a745 !important;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
    }

    .badge.bg-secondary {
        background-color: #6c757d !important;
    }

    /* Responsive design amélioré */
    @media (max-width: 768px) {
        .card {
            margin-bottom: 1rem;
        }
        
        .card-body {
            padding: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const body = document.body;
    const toggleBtn = document.getElementById('darkModeToggle');
    const icon = document.getElementById('darkModeIcon');

    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        if (icon) {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        }
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            body.classList.toggle('dark-mode');
            const isDark = body.classList.contains('dark-mode');
            if (icon) {
                icon.classList.toggle('fa-moon', !isDark);
                icon.classList.toggle('fa-sun', isDark);
            }
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    }

    // Chart.js
    const ctx = document.getElementById('statsChart').getContext('2d');
    const statsChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($statsLabels),
            datasets: [{
                label: '{{ __("Nombre de réservations") }}',
                data: @json($statsData),
                backgroundColor: 'rgba(25, 135, 84, 0.8)',  // vert foncé Bootstrap
                borderColor: 'rgba(25, 135, 84, 1)',
                borderWidth: 1,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1,
                    ticks: {
                        color: body.classList.contains('dark-mode') ? '#cfd8dc' : '#2c3e50'
                    }
                },
                x: {
                    ticks: {
                        color: body.classList.contains('dark-mode') ? '#cfd8dc' : '#2c3e50'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: body.classList.contains('dark-mode') ? '#cfd8dc' : '#2c3e50'
                    }
                }
            }
        }
    });
});
</script>
@endpush
