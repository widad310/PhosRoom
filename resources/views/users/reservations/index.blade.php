@extends('layouts.user')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        line-height: 1.5;
        color: #2c3e50;
        background: url('https://images.pexels.com/photos/2101140/pexels-photo-2101140.jpeg') no-repeat center center fixed;
        background-size: cover;
        margin: 0;
        padding: 0;
        transition: background 0.3s ease, color 0.3s ease;
    }

    .reservations-container {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        min-height: 100vh;
        padding: 100px 0 2rem 0; /* Décalage pour topbar */
    }

    .page-title {
        color: #34495e;
        font-weight: 700;
        font-size: 2.2rem;
        margin-bottom: 2.5rem;
        text-align: center;
        position: relative;
        padding-bottom: 15px;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .page-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #3498db, #2ecc71);
        border-radius: 2px;
    }

    .section-card {
        background: rgba(255, 255, 255, 0.12);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        margin-bottom: 2rem;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: slideInUp 0.6s ease-out;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .section-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .section-header {
        background: linear-gradient(135deg, #1a5a1a 0%, #2e7d32 100%);
        color: white;
        padding: 1.5rem;
        font-size: 1.3rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        border-radius: 15px 15px 0 0;
    }

    .section-header.past {
        background: linear-gradient(135deg, #a5d6a7 0%, #66bb6a 100%);
    }

    .section-icon {
        font-size: 1.5rem;
    }

    .custom-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 10px;
        font-size: 1rem;
        color: #000; /* texte en noir */
    }

    .custom-table thead th {
        background: rgba(255, 255, 255, 0.3);
        border: none;
        padding: 1rem 1.2rem;
        font-weight: 700;
        color: #34495e;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        border-radius: 10px;
        text-align: left;
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
    }

    .custom-table tbody tr {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        box-shadow: none;
        transition: all 0.3s ease;
    }

    .custom-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.18);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgb(0 0 0 / 0.1);
    }

    .custom-table tbody td {
        padding: 1rem 1.2rem;
        vertical-align: middle;
        border-bottom: none;
        font-weight: 500;
        color: #000; /* texte en noir */
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        min-width: 110px;
        text-align: center;
        display: inline-block;
        box-shadow: 0 3px 8px rgb(0 0 0 / 0.1);
        color: #000; /* texte en noir dans badge */
    }

    .status-approuvee {
        background: #1a5a1a; /* vert OCP foncé */
    }

    .status-en_attente {
        background: #66bb6a; /* vert clair */
    }

    .status-refusee {
        background: #d32f2f; /* rouge foncé */
    }

    .status-default {
        background: #9e9e9e;
    }

    .salle-badge {
        background: rgba(198, 237, 208, 0.6);
        color: #1a5a1a;
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.9rem;
        font-weight: 600;
        border: 1px solid rgba(129, 199, 132, 0.7);
        box-shadow: 0 2px 8px rgb(26 90 26 / 0.2);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
        color: #7a869a;
        font-size: 1.2rem;
        font-weight: 500;
    }

    .empty-state-icon {
        font-size: 5rem;
        margin-bottom: 1.5rem;
        opacity: 0.3;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .custom-table {
            font-size: 0.9rem;
        }

        .section-header {
            font-size: 1.1rem;
            padding: 1rem;
        }

        .custom-table thead th,
        .custom-table tbody td {
            padding: 0.7rem;
        }
    }
</style>

<div class="reservations-container">
    <div class="container">

    <h1 class="page-title">
        <i class="fas fa-calendar-alt"></i>
        {{ __('messages.my_reservations') }}
    </h1>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Réservations futures -->
        <div class="section-card">
            <div class="section-header">
                <i class="fas fa-clock section-icon"></i>
                {{ __('messages.upcoming') }}
            </div>
            @if($reservationsFutures->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-calendar-times empty-state-icon"></i>
                    <p>{{ __('messages.no_upcoming_reservations') }}</p>
                </div>
            @else
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user me-1"></i>{{ __('messages.column_name') }}</th>
                            <th><i class="fas fa-door-open me-1"></i>{{ __('messages.column_room') }}</th>
                            <th><i class="fas fa-calendar me-1"></i>{{ __('messages.column_date') }}</th>
                            <th><i class="fas fa-tools me-1"></i>{{ __('messages.equipments_label') }}</th>
                            <th><i class="fas fa-info-circle me-1"></i>{{ __('messages.column_status') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservationsFutures as $reservation)
                            <tr>
                                <td>{{ $reservation->nom }}</td>
                                <td>
                                    <span class="salle-badge">{{ $reservation->salle ? $reservation->salle->nom : __('messages.unknown_room') }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($reservation->date_demande)->format('d/m/Y') }}</td>
                                <td>
                                    @if($reservation->equipements)
                                        <div class="equipment-badges">
                                            @php
                                                $equipmentNames = explode(', ', $reservation->equipements);
                                            @endphp
                                            @foreach(array_slice($equipmentNames, 0, 2) as $equipmentName)
                                                <span class="badge bg-success text-white me-1 mb-1" style="font-size: 0.75rem;">
                                                    <i class="fas fa-tools me-1"></i>
                                                    {{ trim($equipmentName) }}
                                                </span>
                                            @endforeach
                                            @if(count($equipmentNames) > 2)
                                                <span class="badge bg-secondary text-white" style="font-size: 0.75rem;">
                                                    +{{ count($equipmentNames) - 2 }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">{{ __('messages.none') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge status-{{ str_replace('é', 'e', strtolower($reservation->statut)) }}">
                                        {{ ucfirst($reservation->statut) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('users.reservations.show', $reservation->id) }}" class="btn btn-sm btn-info" title="{{ __('messages.view_details') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if(!in_array(strtolower($reservation->statut), ['refusée', 'annulée']))
                                        <form action="{{ route('users.reservations.annuler', $reservation->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('messages.are_you_sure_cancel') }}');" title="{{ __('messages.cancel') }}">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <!-- Réservations passées -->
        <div class="section-card">
            <div class="section-header past">
                <i class="fas fa-history section-icon"></i>
                {{ __('messages.past') }}
            </div>
            @if($reservationsPassees->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-calendar-check empty-state-icon"></i>
                    <p>{{ __('messages.no_past_reservations') }}</p>
                </div>
            @else
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th><i class="fas fa-user me-1"></i>{{ __('messages.column_name') }}</th>
                            <th><i class="fas fa-door-open me-1"></i>{{ __('messages.column_room') }}</th>
                            <th><i class="fas fa-calendar me-1"></i>{{ __('messages.column_date') }}</th>
                            <th><i class="fas fa-tools me-1"></i>{{ __('messages.equipments_label') }}</th>
                            <th><i class="fas fa-info-circle me-1"></i>{{ __('messages.column_status') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reservationsPassees as $reservation)
                            <tr>
                                <td>{{ $reservation->nom }}</td>
                                <td>
                                    <span class="salle-badge">{{ $reservation->salle ? $reservation->salle->nom : __('messages.unknown_room') }}</span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($reservation->date_demande)->format('d/m/Y') }}</td>
                                <td>
                                    @if($reservation->equipements)
                                        <div class="equipment-badges">
                                            @php
                                                $equipmentNames = explode(', ', $reservation->equipements);
                                            @endphp
                                            @foreach(array_slice($equipmentNames, 0, 2) as $equipmentName)
                                                <span class="badge bg-success text-white me-1 mb-1" style="font-size: 0.75rem;">
                                                    <i class="fas fa-tools me-1"></i>
                                                    {{ trim($equipmentName) }}
                                                </span>
                                            @endforeach
                                            @if(count($equipmentNames) > 2)
                                                <span class="badge bg-secondary text-white" style="font-size: 0.75rem;">
                                                    +{{ count($equipmentNames) - 2 }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted small">{{ __('messages.none') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge status-{{ str_replace('é', 'e', strtolower($reservation->statut)) }}">
                                        {{ ucfirst($reservation->statut) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('users.reservations.show', $reservation->id) }}" class="btn btn-sm btn-info" title="{{ __('messages.view_details') }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
