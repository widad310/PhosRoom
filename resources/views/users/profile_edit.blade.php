@extends('layouts.user')

@section('content')
<div class="container py-0">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-5">
            <a href="{{ route('users.profile') }}" class="btn btn-ocp-green rounded-pill px-4">
            <i class="fas fa-arrow-left me-2"></i>{{ __('messages.back') }}
                </a>
            </div>

            <!-- Messages d'alerte -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-0">{{ __('messages.success') }} !</h5>
                            <p class="mb-0">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2 fs-4"></i>
                        <div>
                            <h5 class="mb-1">{{ __('messages.validation_error') }}</h5>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Carte principale -->
            <div class="card shadow-lg border-0 overflow-hidden" style="background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); border-radius: 15px; border: 1px solid rgba(255, 255, 255, 0.15);">
                <div class="row g-0">
                    <!-- Avatar -->
                    <div class="col-md-4 bg-light p-4 d-flex flex-column align-items-center justify-content-center">
                        <div class="avatar-wrapper bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 160px; height: 160px;">
                            <i class="fas fa-user text-ocp-green" style="font-size: 3.5rem;"></i>
                        </div>
                        <h5 class="mb-1 fw-bold text-center">{{ $user->prenom }} {{ $user->nom }}</h5>
                        <p class="text-muted small text-center mb-1">{{ $user->email }}</p>
                        <p class="text-muted small text-center">Membre depuis {{ $user->created_at->format('m/Y') }}</p>
                    </div>

                    <!-- Formulaire -->
                    <div class="col-md-8">
                        <div class="card-body p-4 p-md-5">
                            <form action="{{ route('users.profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Informations personnelles -->
                                <div class="mb-4">
                                    <h5 class="d-flex align-items-center text-dark mb-4">
                                        <span class="icon-circle bg-ocp-green-light me-3">
                                            <i class="fas fa-user text-ocp-green"></i>
                                        </span>
                                        {{ __('messages.personal_information') }}
                                    </h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <div class="info-card p-3 rounded-3 bg-light">
                                                <label for="prenom" class="form-label text-ocp-green mb-1">{{ __('messages.firstname') }}</label>
                                                <input type="text" name="prenom" id="prenom" class="form-control border-0 bg-transparent shadow-none" value="{{ old('prenom', $user->prenom) }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <div class="info-card p-3 rounded-3 bg-light">
                                                <label for="nom" class="form-label text-ocp-green mb-1">{{ __('messages.lastname') }}</label>
                                                <input type="text" name="nom" id="nom" class="form-control border-0 bg-transparent shadow-none" value="{{ old('nom', $user->nom) }}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="info-card p-3 rounded-3 bg-light">
                                        <label for="email" class="form-label text-ocp-green mb-1">{{ __('messages.email') }}</label>
                                        <input type="email" name="email" id="email" class="form-control border-0 bg-transparent shadow-none" value="{{ old('email', $user->email) }}" required>
                                    </div>
                                </div>

                                <!-- Mot de passe -->
                                <div class="mb-4">
                                    <h5 class="d-flex align-items-center text-dark mb-4">
                                        <span class="icon-circle bg-ocp-green-light me-3">
                                            <i class="fas fa-key text-ocp-green"></i>
                                        </span>
                                        {{ __('messages.change_password') }}
                                    </h5>
                                    <p class="text-dark small mb-4">{{ __('messages.leave_blank_keep_current') }}</p>

                                    <div class="info-card p-3 rounded-3 bg-light mb-3">
                                        <label for="current_password" class="form-label text-ocp-green mb-1">{{ __('messages.current_password') }}</label>
                                        <input type="password" name="current_password" id="current_password" class="form-control border-0 bg-transparent shadow-none" autocomplete="current-password">
                                    </div>

                                    <div class="info-card p-3 rounded-3 bg-light mb-3">
                                        <label for="password" class="form-label text-ocp-green mb-1">{{ __('messages.new_password') }}</label>
                                        <input type="password" name="password" id="password" class="form-control border-0 bg-transparent shadow-none" autocomplete="new-password">
                                    </div>

                                    <div class="info-card p-3 rounded-3 bg-light">
                                        <label for="password_confirmation" class="form-label text-ocp-green mb-1">{{ __('messages.confirm_password') }}</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-0 bg-transparent shadow-none" autocomplete="new-password">
                                    </div>
                                </div>

                                <!-- Boutons -->
                                <div class="d-flex justify-content-end gap-3 pt-3">
                                    <a href="{{ route('users.profile') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                        {{ __('messages.cancel') }}
                                    </a>
                                    <button type="submit" class="btn btn-ocp-green rounded-pill px-4">
                                        <i class="fas fa-save me-2"></i>{{ __('messages.save') }}
                                    </button>
                                </div>
                            </form>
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
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .card {
        border-radius: 15px;
    }
    .bg-primary-light {
        background-color: rgba(13, 110, 253, 0.1);
    }
    :root {
        --ocp-green: #009e4f;
        --ocp-green-light: #e6f7ef;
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
