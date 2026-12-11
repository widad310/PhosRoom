@extends('layouts.user')

@section('content')
<div class="container py-0">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card shadow-lg border-0 overflow-hidden"
                 style="background: rgba(255, 255, 255, 0.15);
                        backdrop-filter: blur(8px);
                        -webkit-backdrop-filter: blur(8px);
                        border: 1px solid rgba(255, 255, 255, 0.25);">
                <div class="card-body p-0">
                    <div class="row g-0">
                        <!-- Photo de profil et bouton Mettre à jour -->
                        <div class="col-md-4 bg-light p-4 d-flex flex-column align-items-center justify-content-center">
                            <div class="avatar-wrapper bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center mb-3" 
                                 style="width: 160px; height: 160px;">
                                <i class="fas fa-user text-ocp-green" style="font-size: 3.5rem;"></i>
                            </div>
                            <h4 class="mb-1 fw-bold">{{ $user->prenom }} {{ $user->nom }}</h4>
                            <div class="d-flex align-items-center text-muted mb-3">
                                <i class="fas fa-calendar-alt me-2"></i>
                                <small>{{ __('messages.member_since') }} {{ $user->created_at->format('m/Y') }}</small>
                            </div>
                            <a href="{{ route('users.profile.edit') }}" class="btn btn-ocp-green rounded-pill px-4 mt-3">
                                <i class="fas fa-edit me-2"></i>{{ __('messages.update') }}
                            </a>
                        </div>

                        <!-- Informations du profil -->
                        <div class="col-md-8 p-4">
                            <!-- Section Informations personnelles -->
                            <div class="mb-4 pb-3 border-bottom">
                                <h5 class="d-flex align-items-center text-dark mb-4">
                                    <span class="icon-circle bg-ocp-green-light me-3">
                                        <i class="fas fa-user text-ocp-green"></i>
                                    </span>
                                    {{ __('messages.personal_information') }}
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="info-card p-3 rounded-3 bg-light"
                                             style="background: rgba(255, 255, 255, 0.15);
                                                    backdrop-filter: blur(8px);
                                                    -webkit-backdrop-filter: blur(8px);
                                                    border: 1px solid rgba(255, 255, 255, 0.25);">
                                            <label class="form-label text-muted small mb-1">{{ __('messages.firstname') }}</label>
                                            <p class="mb-0 fw-medium fs-5">{{ $user->prenom }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="info-card p-3 rounded-3 bg-light"
                                             style="background: rgba(255, 255, 255, 0.15);
                                                    backdrop-filter: blur(8px);
                                                    -webkit-backdrop-filter: blur(8px);
                                                    border: 1px solid rgba(255, 255, 255, 0.25);">
                                            <label class="form-label text-muted small mb-1">{{ __('messages.lastname') }}</label>
                                            <p class="mb-0 fw-medium fs-5">{{ $user->nom }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section Coordonnées -->
                            <div class="mb-4 pb-3 border-bottom">
                                <h5 class="d-flex align-items-center text-dark mb-4">
                                    <span class="icon-circle bg-ocp-green-light me-3">
                                        <i class="fas fa-envelope text-ocp-green"></i>
                                    </span>
                                    {{ __('messages.contact') }}
                                </h5>
                                <div class="info-card p-3 rounded-3 bg-light"
                                     style="background: rgba(255, 255, 255, 0.15);
                                            backdrop-filter: blur(8px);
                                            -webkit-backdrop-filter: blur(8px);
                                            border: 1px solid rgba(255, 255, 255, 0.25);">
                                    <label class="form-label text-muted small mb-1">{{ __('messages.email') }}</label>
                                    <div class="d-flex align-items-center">
                                        <p class="mb-0 fw-medium fs-5 me-3">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Section Autres informations -->
                            <div class="mb-0">
                                <h5 class="d-flex align-items-center text-dark mb-4">
                                    <span class="icon-circle bg-ocp-green-light me-3">
                                        <i class="fas fa-info-circle text-ocp-green"></i>
                                    </span>
                                    {{ __('messages.other_information') }}
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="info-card p-3 rounded-3 bg-light"
                                             style="background: rgba(255, 255, 255, 0.15);
                                                    backdrop-filter: blur(8px);
                                                    -webkit-backdrop-filter: blur(8px);
                                                    border: 1px solid rgba(255, 255, 255, 0.25);">
                                            <label class="form-label text-muted small mb-1">{{ __('messages.registration_date') }}</label>
                                            <p class="mb-0 fw-medium fs-5">
                                                <i class="far fa-calendar me-2 text-muted"></i>
                                                {{ $user->created_at->translatedFormat('d F Y') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="info-card p-3 rounded-3 bg-light"
                                             style="background: rgba(255, 255, 255, 0.15);
                                                    backdrop-filter: blur(8px);
                                                    -webkit-backdrop-filter: blur(8px);
                                                    border: 1px solid rgba(255, 255, 255, 0.25);">
                                            <label class="form-label text-muted small mb-1">{{ __('messages.last_update') }}</label>
                                            <p class="mb-0 fw-medium fs-5">
                                                <i class="far fa-clock me-2 text-muted"></i>
                                                {{ $user->updated_at->translatedFormat('d F Y \à H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
</div>

<style>
    .avatar-wrapper {
        transition: all 0.3s ease;
    }
    .avatar-wrapper:hover {
        transform: scale(1.05);
    }
    .icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .info-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
    }
    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .card {
        border-radius: 15px;
    }
    .progress {
        border-radius: 3px;
    }
    :root {
        --ocp-green: #009e4f; /* Remplace par le code exact si tu en as un */
        --ocp-green-light: #e6f7ef; /* Un vert très clair pour les backgrounds */
    }
    .text-ocp-green {
        color: var(--ocp-green) !important;
    }
    .bg-ocp-green {
        background-color: var(--ocp-green) !important;
    }
    .bg-ocp-green-light {
        background-color: var(--ocp-green-light) !important;
    }
    .btn-ocp-green {
        background-color: var(--ocp-green) !important;
        color: #fff !important;
        border: none;
    }
    .btn-ocp-green:hover {
        background-color: #007a3d !important;
    }
</style>
@endsection
