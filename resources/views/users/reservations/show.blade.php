@extends('layouts.user')

@section('content')
<style>
    body, .reservation-details-card {
        font-family: 'Inter', Arial, sans-serif;
    }
    .reservation-details-title {
        background: rgba(255,255,255,0.7);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        color: #222;
        border-radius: 14px;
        font-weight: 700;
        font-size: 2rem;
        padding: 1rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        text-align: center;
        letter-spacing: 0.5px;
    }
    .reservation-details-card {
        background: #fff;
        color: #222;
        border-radius: 18px;
        box-shadow: 0 6px 32px rgba(0,0,0,0.08);
        border: 1px solid #e0e0e0;
    }
    .reservation-details-card p strong {
        color: #007A33;
        font-weight: 600;
    }
    .reservation-details-card p {
        font-size: 1.08rem;
        margin-bottom: 0.7rem;
    }
    .reservation-details-card .btn {
        font-family: inherit;
        font-weight: 500;
    }
    
    .equipment-list {
        margin-top: 0.5rem;
    }
    
    .equipment-list .badge {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
        border-radius: 20px;
        font-weight: 500;
    }
    
    .equipment-list .badge:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }
</style>
<div class="container py-5" style="max-width: 600px;">
    <div class="reservation-details-title">{{ __('messages.reservation_details') }}</div>
    <div class="reservation-details-card p-4">
        <p><strong>{{ __('messages.name_label') }} :</strong> {{ $reservation->nom }}</p>
        <p><strong>{{ __('messages.room_label') }} :</strong> {{ $reservation->salle ? $reservation->salle->nom : __('messages.unknown_room') }}</p>
        <p><strong>{{ __('messages.request_date') }} :</strong> {{ \Carbon\Carbon::parse($reservation->date_demande)->format('d/m/Y') }}</p>
        <p><strong>{{ __('messages.purpose') }} :</strong> {{ $reservation->motif  }}</p>
        <p><strong>{{ __('messages.duration') }} :</strong> {{ $reservation->duree_type ?? __('messages.none') }}</p>
        <p><strong>{{ __('messages.tea_break') }} :</strong> {{ $reservation->pause_the ? 'Oui' : 'Non' }}</p>
        <p><strong>{{ __('messages.lunch_break') }} :</strong> {{ $reservation->pause_dej ? 'Oui' : 'Non' }}</p>
        
        <!-- Équipements demandés -->
        @if($reservation->equipements)
            <div class="mt-4">
                <p><strong>{{ __('messages.requested_equipments') }} :</strong></p>
                <div class="equipment-list">
                    @php
                        $equipmentNames = explode(', ', $reservation->equipements);
                    @endphp
                    @foreach($equipmentNames as $equipmentName)
                        <span class="badge bg-success text-white me-2 mb-2">
                            <i class="fas fa-tools me-1"></i>
                            {{ trim($equipmentName) }}
                        </span>
                    @endforeach
                </div>
            </div>
        @else
            <p><strong>{{ __('messages.requested_equipments') }} :</strong> {{ __('messages.no_specific_equipment_requested') }}</p>
        @endif
        
        <p><strong>{{ __('messages.status_label') }} :</strong> {{ ucfirst($reservation->statut) }}</p>

        <a href="{{ url()->previous() }}" class="btn btn-primary mt-3">
            <i class="fas fa-arrow-left"></i> {{ __('messages.back') }}
        </a>
    </div>
</div>
@endsection
