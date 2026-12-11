@extends('layouts.user')

@section('content')
<div class="container-fluid px-4">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                        <h5 class="mb-0 d-flex align-items-center">
                            <i class="fas fa-door-open text-success me-2"></i>
                            {{ __('messages.rooms_list') }}
                            <span class="badge bg-success-subtle text-success ms-2">{{ $rooms->total() }}</span>
                        </h5>

                        <form method="GET" action="{{ route('users.room.index') }}" class="mt-3 mt-md-0">
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <select name="statut" class="form-select form-select-sm">
                                        <option value="">{{ __('messages.all_status') }}</option>
                                        <option value="disponible" {{ request('statut') == 'disponible' ? 'selected' : '' }}>
                                            {{ __('messages.available') }}
                                        </option>
                                        <option value="en_maintenance" {{ request('statut') == 'en_maintenance' ? 'selected' : '' }}>
                                            {{ __('messages.maintenance') }}
                                        </option>
                                        <option value="reserve" {{ request('statut') == 'reserve' ? 'selected' : '' }}>
                                            {{ __('messages.reserved') }}
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <select name="capacity" class="form-select form-select-sm">
                                        <option value="">{{ __('messages.all_capacities') }}</option>
                                        @foreach([10, 15, 20, 25, 30, '30+'] as $capacity)
                                            <option value="{{ $capacity }}" {{ request('capacity') == $capacity ? 'selected' : '' }}>
                                                {{ $capacity }} {{ $capacity == '30+' ? __('messages.people')."+" : __('messages.people') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 d-flex">
                                    <button type="submit" class="btn btn-sm btn-success flex-grow-1">
                                        <i class="fas fa-filter me-1"></i> {{ __('messages.filter') }}
                                    </button>
                                    @if(request()->has('statut') || request()->has('capacity'))
                                        <a href="{{ route('users.room.index') }}" class="btn btn-sm btn-outline-secondary ms-2">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card-body pt-0">
                    @if($rooms->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-door-closed fa-4x text-muted mb-4"></i>
                            <h4 class="text-muted mb-3">{{ __('messages.no_rooms_found') }}</h4>
                            <p class="text-muted mb-4">{{ __('messages.try_different_filters') }}</p>
                            <a href="{{ route('users.room.index') }}" class="btn btn-success px-4">
                                <i class="fas fa-sync-alt me-2"></i> {{ __('messages.reset_filters') }}
                            </a>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($rooms as $room)
                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="card room-card h-100 border-0 shadow-sm position-relative overflow-hidden">
                                    <div class="position-absolute top-0 end-0 m-3" style="z-index: 10;">
                                        @php
                                            $statusConfig = [
                                                'disponible' => ['color' => 'success', 'icon' => 'check-circle'],
                                                'maintenance' => ['color' => 'warning', 'icon' => 'tools'],
                                                'default' => ['color' => 'secondary', 'icon' => 'calendar-times']
                                            ];
                                            $config = $statusConfig[$room->statut] ?? $statusConfig['default'];
                                        @endphp
                                        <span class="badge bg-{{ $config['color'] }}-subtle text-{{ $config['color'] }} px-3 py-2 rounded-pill">
                                            <i class="fas fa-{{ $config['icon'] }} me-1"></i>
                                            {{ $room->statut }}
                                        </span>
                                    </div>

                                    <div class="card-header p-0 border-0 overflow-hidden">
                                        <div class="room-media position-relative">
                                            @if($room->image)
                                                <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->nom }}" class="img-fluid w-100" style="height: 180px; object-fit: cover;">
                                            @else
                                                <div class="room-placeholder d-flex align-items-center justify-content-center bg-light" style="height: 180px;">
                                                    <i class="fas fa-door-open fa-4x text-muted"></i>
                                                </div>
                                            @endif
                                            <div class="room-overlay position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
                                                <h5 class="mb-0 text-white fw-bold">{{ $room->nom }}</h5>
                                                <div class="mt-2">
                                                    <span class="badge bg-white text-dark">
                                                        <i class="fas fa-users me-1"></i> {{ $room->capacite }} {{ __('messages.people') }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body p-4">
                                        <div class="mb-3">
                                            <h6 class="text-muted small text-uppercase mb-2 d-flex align-items-center">
                                                <i class="fas fa-info-circle me-2 text-success"></i>
                                                {{ __('messages.description') }}
                                            </h6>
                                            <p class="text-dark mb-0">{{ Str::limit($room->description_localized, 100) }}</p>
                                        </div>

                                        <!-- Équipements -->
                                        <div class="mb-3">
                                            <h6 class="text-muted small text-uppercase mb-2 d-flex align-items-center">
                                                <i class="fas fa-tools me-2 text-success"></i>
                                                {{ __('messages.equipments') }}
                                            </h6>
                                            @if($room->equipments->count() > 0)
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($room->equipments->take(3) as $equipment)
                                                        <span class="badge bg-light text-dark border">
                                                            <i class="fas fa-tools me-1"></i>
                                                            {{ $equipment->nom }}
                                                            @if($equipment->pivot->quantité > 1)
                                                                ({{ $equipment->pivot->quantité }})
                                                            @endif
                                                        </span>
                                                    @endforeach
                                                    @if($room->equipments->count() > 3)
                                                        <span class="badge bg-secondary text-white">
                                                            +{{ $room->equipments->count() - 3 }} {{ __('messages.others') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @else
                                                <p class="text-muted small mb-0">{{ __('messages.no_specific_equipment_requested') }}</p>
                                            @endif
                                        </div>

                                        <div class="mb-4">
                                            <h6 class="text-muted small text-uppercase mb-2 d-flex align-items-center">
                                                <i class="fas fa-map-marker-alt me-2 text-success"></i>
                                                {{ __('messages.location') }}
                                            </h6>
                                            <p class="text-dark mb-0">
                                                <span class="badge bg-light text-dark border px-3 py-2">
                                                    <i class="fas fa-building me-1"></i> {{ $room->localisation }}
                                                </span>
                                            </p>
                                        </div>

                                        <hr class="my-4">

                                        <div class="d-grid gap-2">
                                            <a href="{{ route('users.room.show', ['room' => $room->id]) }}" 
                                               class="btn btn-outline-success btn-hover-light rounded-pill shadow-sm">
                                               <i class="fas fa-eye me-2"></i>
                                               {{ __('messages.view_details') }}
                                            </a>

                                            @if($room->statut == 'disponible')
                                                <a href="{{ route('users.reservations.create', ['roomId' => $room->id]) }}" 
                                                   class="btn btn-success btn-hover-light rounded-pill shadow-sm">
                                                    <i class="fas fa-calendar-plus me-2"></i>
                                                    {{ __('messages.reserve') }}
                                                </a>
                                            @else
                                                <button class="btn btn-light rounded-pill" disabled>
                                                    <i class="fas fa-ban me-2"></i>
                                                    {{ __('messages.unavailable') }}
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        @if($rooms->hasPages())
                        <div class="d-flex justify-content-center mt-5">
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    @if ($rooms->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link rounded-start-pill">
                                                <i class="fas fa-arrow-left"></i>
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link rounded-start-pill" href="{{ $rooms->previousPageUrl() }}">
                                                <i class="fas fa-arrow-left"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @foreach(range(1, $rooms->lastPage()) as $page)
                                        <li class="page-item {{ $rooms->currentPage() == $page ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $rooms->url($page) }}">{{ $page }}</a>
                                        </li>
                                    @endforeach

                                    @if ($rooms->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link rounded-end-pill" href="{{ $rooms->nextPageUrl() }}">
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link rounded-end-pill">
                                                <i class="fas fa-arrow-right"></i>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
:root {
    --primary-color: #28a745;
    --primary-hover: #218838;
    --success-color: #28a745;
    --warning-color: #ffc107;
    --info-color: #17a2b8;
    --border-radius: 12px;
    --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    --transition: all 0.3s ease;
}

.card.shadow-sm.border-0.h-100 {
    background-color: rgba(255, 255, 255, 0.45) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    color: #222;
    box-shadow: 0 6px 32px rgba(0,0,0,0.08) !important;
    border: 1px solid #e0e0e0 !important;
}

.card-header.bg-white.border-0.py-3 {
    background-color: rgba(255, 255, 255, 0.15) !important;
    border: none !important;
    /* Pas de blur ici pour garder le header lisible */
}

.card-body.pt-0 {
    background-color: transparent !important;
    color: #222;
}

.room-media, .room-placeholder {
    border-radius: var(--border-radius) var(--border-radius) 0 0;
    overflow: hidden;
}

.badge {
    font-weight: 500;
    letter-spacing: 0.5px;
}

.btn {
    transition: var(--transition);
    font-weight: 500;
    border-width: 2px;
}

.btn-hover-light:hover {
    background-color: rgba(255, 255, 255, 0.9) !important;
    color: var(--primary-color) !important;
}

.btn-success {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-success:hover {
    background-color: var(--primary-hover);
    border-color: var(--primary-hover);
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.pagination .page-link {
    color: var(--primary-color);
    margin: 0 2px;
    border-radius: 8px !important;
}

.pagination .page-link:hover {
    background-color: #f8f9fa;
}

.bg-success-subtle {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.bg-warning-subtle {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.bg-secondary-subtle {
    background-color: rgba(108, 117, 125, 0.1) !important;
}

@media (max-width: 768px) {
    .room-media img, .room-placeholder {
        height: 150px !important;
    }
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.room-card {
    animation: fadeIn 0.6s ease forwards;
    opacity: 0;
}

.room-card:nth-child(1) { animation-delay: 0.1s; }
.room-card:nth-child(2) { animation-delay: 0.2s; }
.room-card:nth-child(3) { animation-delay: 0.3s; }
.room-card:nth-child(4) { animation-delay: 0.4s; }
.room-card:nth-child(5) { animation-delay: 0.5s; }
.room-card:nth-child(6) { animation-delay: 0.6s; }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const alertList = document.querySelectorAll('.alert');
    alertList.forEach(function(alert) {
        setTimeout(function() {
            bootstrap.Alert.getInstance(alert)?.close();
        }, 5000);
    });

    document.querySelectorAll('.room-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.1)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.08)';
        });
    });

    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection
