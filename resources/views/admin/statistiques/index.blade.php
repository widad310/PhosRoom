@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">

    {{-- Cartes de statistiques principales --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-gradient-ocp p-3 text-white">
                <h6 class="mb-1">📅 {{ __('messages.reservations') }}</h6>
                <h3>{{ $totalReservations ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-gradient-ocp-light p-3 text-dark">
                <h6 class="mb-1">👥 {{ __('messages.users') }}</h6>
                <h3>{{ $totalUsers ?? 0 }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-gradient-ocp p-3 text-white">
                <h6 class="mb-1">📈 {{ __('messages.statistics') }}</h6>
                <h3>{{ $avgOccupation ?? 0 }}%</h3>
            </div>
        </div>
    </div>

    {{-- Rangée principale --}}
    <div class="row">
        {{-- Occupation par salle --}}
        <div class="col-md-6">
            <div class="card p-3">
                <h5 class="mb-3">📋 Occupation par salle</h5>
                @foreach ($occupations as $salle)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>{{ $salle['nom'] }}</span>
                            <span>{{ $salle['taux'] }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar
                                @if($loop->index == 0) bg-gradient-ocp
                                @elseif($loop->index == 1) bg-success bg-opacity-50
                                @elseif($loop->index == 2) bg-warning bg-opacity-50
                                @else bg-secondary bg-opacity-50
                                @endif"
                                role="progressbar"
                                style="width: {{ $salle['taux'] }}%;"
                                aria-valuenow="{{ $salle['taux'] }}"
                                aria-valuemin="0"
                                aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Colonne droite --}}
        <div class="col-md-6 d-flex flex-column">
            {{-- Réservations par jour --}}
            <div class="card p-3 mb-4 flex-grow-1">
                <h5 class="mb-3">📊 Réservations par jour de la semaine</h5>
                @php
                    $jours = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
                    $reservationsArray = $reservationsParJour->toArray();
                    $maxReservations = max(array_values($reservationsArray));
                    $colors = ['bg-gradient-ocp', 'bg-gradient-ocp', 'bg-gradient-ocp', 'bg-success bg-opacity-50', 'bg-warning bg-opacity-50', 'bg-secondary bg-opacity-50', 'bg-secondary bg-opacity-50'];
                    $englishDays = ['Monday' => 'Lundi', 'Tuesday' => 'Mardi', 'Wednesday' => 'Mercredi',
                                    'Thursday' => 'Jeudi', 'Friday' => 'Vendredi', 'Saturday' => 'Samedi',
                                    'Sunday' => 'Dimanche'];
                @endphp
                @foreach ($jours as $index => $jour)
                    @php
                        $englishDay = array_search($jour, $englishDays);
                        $total = $reservationsArray[$englishDay] ?? 0;
                        $pourcentage = $maxReservations > 0 ? round(($total / $maxReservations) * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>{{ $jour }}</span>
                            <span>{{ $total }} ({{ $pourcentage }}%)</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar {{ $colors[$index] }}"
                                role="progressbar"
                                style="width: {{ $pourcentage }}%;"
                                aria-valuenow="{{ $pourcentage }}"
                                aria-valuemin="0"
                                aria-valuemax="100">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Top utilisateurs --}}
            <div class="card p-3 flex-grow-1">
                <h5 class="mb-3">🏅 Top utilisateurs</h5>
                <ul class="list-group">
                    @forelse ($topUsers as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $user->nom }}</span>
                            <span class="badge bg-gradient-ocp text-white rounded-pill">{{ $user->reservations_count }} réservations</span>
                        </li>
                    @empty
                        <li class="list-group-item">Aucun utilisateur trouvé.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* Dégradé vert OCP foncé */
    .card-gradient-ocp {
        background: linear-gradient(135deg, #00843d 0%, #33a04d 100%);
        color: white !important;
        border: none;
    }

    /* Variante plus claire pour textes sombres */
    .card-gradient-ocp-light {
        background: linear-gradient(135deg, #66bb6a 0%, #a5d6a7 100%);
        color: #004d1a !important;
        border: none;
    }

    /* Progress bar dégradé vert OCP */
    .bg-gradient-ocp {
        background: linear-gradient(90deg, #00843d, #33a04d) !important;
    }
</style>
@endpush
