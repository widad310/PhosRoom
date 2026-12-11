@extends('layouts.user')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-success text-white py-3 border-0">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="h5 mb-1 fw-semibold">
                                <i class="bi bi-calendar-plus me-2"></i>{{ __('messages.reserve_for') }} : {{ $room->nom }}
                            </h3>
                            <p class="small mb-0 opacity-75">{{ __('messages.please_fill_reservation_details') }}</p>
                        </div>
                        <div class="badge bg-white text-success rounded-pill">
                            <i class="bi bi-people-fill me-1"></i> {{ __('messages.capacity_label') }} : {{ $room->capacite }} {{ __('messages.people') }}
                        </div>
                    </div>
                </div>
                
                <div class="card-body px-4 py-4">
                    <form action="{{ route('reservations.store') }}" method="POST" class="needs-validation" novalidate>
                        @csrf
                        <input type="hidden" name="salle_id" value="{{ $room->id }}">

                        <!-- Section Informations de base -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-info-circle-fill text-success"></i>
                                </div>
                                <h5 class="text-dark mb-0">{{ __('messages.main_information') }}</h5>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nom" class="form-label fw-medium">{{ __('messages.reservation_title') }} <span class="text-danger">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-light"><i class="bi bi-card-heading text-muted"></i></span>
                                        <input type="text" class="form-control rounded-end" id="nom" name="nom" required value="{{ old('nom') }}" placeholder="Ex: Q3 Sales meeting">
                                        <div class="invalid-feedback">
                                            {{ __('messages.please_enter_title') }}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="date_demande" class="form-label fw-medium">{{ __('messages.desired_date') }} <span class="text-danger">*</span></label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-light"><i class="bi bi-calendar-date text-muted"></i></span>
                                        <input type="date" class="form-control rounded-end" id="date_demande" name="date_demande" required value="{{ old('date_demande') }}" min="{{ date('Y-m-d') }}">
                                        <div class="invalid-feedback">
                                            {{ __('messages.please_select_date') }}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="motif" class="form-label fw-medium">{{ __('messages.purpose') }} <span class="text-danger">*</span></label>
                                    <select class="form-select" id="motif" name="motif" required>
                                        <option value="" disabled selected>{{ __('messages.select_placeholder') }}</option>
                                        <option value="réunion" {{ old('motif') == 'réunion' ? 'selected' : '' }}>{{ __('messages.purpose_meeting') }}</option>
                                        <option value="formation" {{ old('motif') == 'formation' ? 'selected' : '' }}>{{ __('messages.purpose_training') }}</option>
                                        <option value="workshop" {{ old('motif') == 'workshop' ? 'selected' : '' }}>{{ __('messages.purpose_workshop') }}</option>
                                        <option value="conférence" {{ old('motif') == 'conférence' ? 'selected' : '' }}>{{ __('messages.purpose_conference') }}</option>
                                        <option value="autre" {{ old('motif') == 'autre' ? 'selected' : '' }}>{{ __('messages.purpose_other') }}</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        {{ __('messages.select_placeholder') }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="nbr_participants" class="form-label fw-medium">
                                        {{ __('messages.number_of_participants') }} <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control" id="nbr_participants" name="nbr_participants"
                                        min="1" max="{{ $room->capacite }}" value="{{ old('nbr_participants') }}" required
                                        placeholder="Ex: 8">
                                    <div class="invalid-feedback">
                                        {{ __('messages.please_enter_valid_number', ['max' => $room->capacite]) }}
                                    </div>
                                </div>

                                
                                <div class="col-md-6">
                                    <label for="duree_type" class="form-label fw-medium">{{ __('messages.duration') }} <span class="text-danger">*</span></label>
                                    <select class="form-select" id="duree_type" name="duree_type" required onchange="toggleDureeInput()">
                                        <option value="" disabled selected>{{ __('messages.select_placeholder') }}</option>
                                        <option value="semi journée" {{ old('duree_type') == 'semi journée' ? 'selected' : '' }}>{{ __('messages.duration_halfday') }}</option>
                                        <option value="journée complète" {{ old('duree_type') == 'journée complète' ? 'selected' : '' }}>{{ __('messages.duration_fullday') }}</option>
                                        <option value="2 jours" {{ old('duree_type') == '2 jours' ? 'selected' : '' }}>{{ __('messages.duration_2days') }}</option>
                                        <option value="3 jours" {{ old('duree_type') == '3 jours' ? 'selected' : '' }}>{{ __('messages.duration_3days') }}</option>
                                        <option value="plus" {{ old('duree_type') == 'plus' ? 'selected' : '' }}>{{ __('messages.duration_custom') }}</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        {{ __('messages.select_placeholder') }}
                                    </div>
                                </div>

                                <!-- Nouveau champ demi-journée -->
                                <div class="col-md-6" id="demi_journee_choix_div" style="display: none;">
                                    <label for="demi_journee_choix" class="form-label fw-medium">{{ __('messages.halfday_choice') }} <span class="text-danger">*</span></label>
                                    <select class="form-select" id="demi_journee_choix" name="demi_journee_choix">
                                        <option value="" disabled selected>{{ __('messages.select_placeholder') }}</option>
                                        <option value="matin" {{ old('demi_journee_choix') == 'matin' ? 'selected' : '' }}>{{ __('messages.morning') }}</option>
                                        <option value="apres-midi" {{ old('demi_journee_choix') == 'apres-midi' ? 'selected' : '' }}>{{ __('messages.afternoon') }}</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        {{ __('messages.please_choose_morning_afternoon') }}
                                    </div>
                                </div>
                                
                                <div class="col-md-6" id="duree_input_div" style="display: none;">
                                    <label for="duree" class="form-label fw-medium">{{ __('messages.number_of_days') }} <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="duree" name="duree" min="4" value="{{ old('duree') }}" placeholder="Minimum 4 jours">
                                    <div class="invalid-feedback">
                                        {{ __('messages.please_enter_valid_days_min', ['min' => 4]) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section Options -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-gear-fill text-success"></i>
                                </div>
                                <h5 class="text-dark mb-0">{{ __('messages.additional_options') }}</h5>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-12">
                                    <!-- Équipements disponibles dans cette salle -->
                                    @if($room->equipments->count() > 0)
                                        <div class="alert alert-info border-0 mb-3">
                                            <h6 class="mb-2">
                                                <i class="fas fa-info-circle me-2"></i>
                                                {{ __('messages.equipments_available_in_room') }}
                                            </h6>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($room->equipments as $roomEquipment)
                                                    <span class="badge bg-success text-white">
                                                        <i class="fas fa-tools me-1"></i>
                                                        {{ $roomEquipment->nom }}
                                                        @if($roomEquipment->pivot->quantité > 1)
                                                            ({{ $roomEquipment->pivot->quantité }})
                                                        @endif
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <label class="form-label fw-medium">{{ __('messages.required_equipments') }}</label>
                                    <div class="row g-3">
                                        @foreach($equipments as $equipment)
                                            <div class="col-md-6 col-lg-4">
                                                <div class="form-check equipment-checkbox p-3 border rounded-3">
                                                    <input class="form-check-input equipment-checkbox-input" 
                                                           type="checkbox" 
                                                           name="equipments[]" 
                                                           value="{{ $equipment->id }}" 
                                                           id="equipment_{{ $equipment->id }}"
                                                           data-equipment-id="{{ $equipment->id }}"
                                                           {{ in_array($equipment->id, old('equipments', [])) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="equipment_{{ $equipment->id }}">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-tools text-success me-2"></i>
                                                            <div class="flex-grow-1">
                                                                <strong>{{ $equipment->nom }}</strong>
                                                                @if($equipment->quantité > 1)
                                                                    <br><small class="text-muted">({{ $equipment->quantité }} {{ __('messages.people') }})</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="quantity-input mt-2" id="quantity_{{ $equipment->id }}" style="display: none;">
                                                            <label class="form-label small mb-1">{{ __('messages.quantity') }} :</label>
                                                            <input type="number" 
                                                                   class="form-control form-control-sm" 
                                                                   name="equipment_quantities[{{ $equipment->id }}]" 
                                                                   value="{{ old("equipment_quantities.{$equipment->id}", 1) }}" 
                                                                   min="1" 
                                                                   max="{{ $equipment->quantité }}">
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-text mt-2">
                                        <i class="fas fa-info-circle me-1"></i>
                                        {{ __('messages.required_equipments') }}
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-check form-switch ps-0">
                                        <div class="d-flex align-items-center">
                                            <input class="form-check-input ms-0 me-2" type="checkbox" id="pause_the" name="pause_the" value="1" {{ old('pause_the') ? 'checked' : '' }}>
                                            <div>
                                                <label class="form-check-label fw-medium" for="pause_the">{{ __('messages.coffee_tea_break') }}</label>
                                                <div class="form-text small">{{ __('messages.catering_optional') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-check form-switch ps-0">
                                        <div class="d-flex align-items-center">
                                            <input class="form-check-input ms-0 me-2" type="checkbox" id="pause_dejeuner" name="pause_dejeuner" value="1" {{ old('pause_dejeuner') ? 'checked' : '' }}>
                                            <div>
                                                <label class="form-check-label fw-medium" for="pause_dejeuner">{{ __('messages.catering_on_request') }}</label>
                                                <div class="form-text small">{{ __('messages.catering_on_request') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-3">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-pill px-4">
                                <i class="bi bi-arrow-left me-2"></i>{{ __('messages.back') }}
                            </a>
                            <button type="submit" class="btn btn-success rounded-pill px-4 py-2 shadow-sm">
                                <i class="bi bi-check-circle me-2"></i>{{ __('messages.confirm_reservation') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="mt-4 text-center">
                <p class="small text-muted mb-1">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ __('messages.required_fields_notice') }}
                </p>
                <p class="small text-muted">
                    <i class="bi bi-info-circle me-1"></i> {{ __('messages.reservation_subject_to_validation') }}
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function toggleDureeInput() {
    const dureeType = document.getElementById('duree_type').value;
    const dureeInputDiv = document.getElementById('duree_input_div');
    const demiJourneeDiv = document.getElementById('demi_journee_choix_div');
    const demiJourneeSelect = document.getElementById('demi_journee_choix');
    const dureeInput = document.getElementById('duree');

    if (dureeType === 'plus') {
        dureeInputDiv.style.display = 'block';
        dureeInput.required = true;

        demiJourneeDiv.style.display = 'none';
        demiJourneeSelect.required = false;
        demiJourneeSelect.value = '';
    } else if (dureeType === 'semi journée') {
        demiJourneeDiv.style.display = 'block';
        demiJourneeSelect.required = true;

        dureeInputDiv.style.display = 'none';
        dureeInput.required = false;
        dureeInput.value = '';
    } else {
        dureeInputDiv.style.display = 'none';
        dureeInput.required = false;
        dureeInput.value = '';

        demiJourneeDiv.style.display = 'none';
        demiJourneeSelect.required = false;
        demiJourneeSelect.value = '';
    }
}

// Validation Bootstrap
(function () {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            
            form.classList.add('was-validated')
        }, false)
    })
})()

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    toggleDureeInput();
    
    // Définir la date minimum comme aujourd'hui
    const today = new Date().toISOString().split('T')[0];
    document.getElementById("date_demande").min = today;
    
    // Gestion des checkboxes d'équipements
    const equipmentCheckboxes = document.querySelectorAll('.equipment-checkbox-input');
    equipmentCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const equipmentId = this.dataset.equipmentId;
            const quantityInput = document.getElementById(`quantity_${equipmentId}`);
            
            if (this.checked) {
                quantityInput.style.display = 'block';
            } else {
                quantityInput.style.display = 'none';
                quantityInput.querySelector('input').value = 1;
            }
        });
        
        // Initialiser l'état des champs de quantité
        if (checkbox.checked) {
            const equipmentId = checkbox.dataset.equipmentId;
            const quantityInput = document.getElementById(`quantity_${equipmentId}`);
            quantityInput.style.display = 'block';
        }
    });
    
    // Validation de disponibilité de la salle
    const dateInput = document.getElementById('date_demande');
    const salleId = {{ $room->id }};
    
    dateInput.addEventListener('change', function() {
        const selectedDate = this.value;
        if (selectedDate) {
            checkRoomAvailability(salleId, selectedDate);
        }
    });
});

// Fonction pour vérifier la disponibilité de la salle
function checkRoomAvailability(salleId, date) {
    fetch(`/api/check-room-availability/${salleId}/${date}`)
        .then(response => response.json())
        .then(data => {
            const dateInput = document.getElementById('date_demande');
            const feedback = document.getElementById('date-feedback');
            
            if (!data.available) {
                dateInput.classList.add('is-invalid');
                if (!feedback) {
                    const div = document.createElement('div');
                    div.id = 'date-feedback';
                    div.className = 'invalid-feedback';
                    div.textContent = `{{ __('messages.room_already_reserved_on_date') }}`;
                    dateInput.parentNode.appendChild(div);
                }
            } else {
                dateInput.classList.remove('is-invalid');
                const feedback = document.getElementById('date-feedback');
                if (feedback) {
                    feedback.remove();
                }
            }
        })
        .catch(error => {
            console.error('Erreur lors de la vérification:', error);
        });
}
</script>

<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
    .card-header {
        background: rgba(40, 167, 69, 0.8); /* Vert OCP plus visible */
        color: white;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }
    .card.shadow-sm.border-0 {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #212529;
    }
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        padding: 10px 15px;
        transition: all 0.3s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #28a745; /* Vert OCP */
        box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
    }
    .input-group-text {
        border-radius: 8px 0 0 8px !important;
        background-color: #f8f9fa;
        border-right: none;
    }
    .form-control.rounded-end {
        border-radius: 0 8px 8px 0 !important;
    }
    .btn {
        border-radius: 20px;
        padding: 8px 20px;
        font-weight: 500;
        transition: all 0.3s;
    }
    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
    }
    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
        transform: translateY(-2px);
        color: white;
    }
    .btn-outline-secondary:hover {
        transform: translateY(-2px);
    }
    .invalid-feedback {
        font-size: 0.85rem;
    }
    .form-text {
        font-size: 0.85rem;
        color: #000000;
    }
    .form-check-input:checked {
        background-color: #28a745;
        border-color: #28a745;
    }

    .equipment-checkbox {
        transition: all 0.3s ease;
        border: 1px solid #e9ecef !important;
        background-color: #f8f9fa;
    }

    .equipment-checkbox:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #28a745 !important;
        background-color: #f0f8f0;
    }

    .equipment-checkbox .form-check-input:checked + .form-check-label {
        color: #28a745;
        font-weight: 600;
    }

    .equipment-checkbox .form-check-label {
        cursor: pointer;
        width: 100%;
    }

    .equipment-checkbox .fas {
        font-size: 1.1rem;
    }
</style>
@endsection
