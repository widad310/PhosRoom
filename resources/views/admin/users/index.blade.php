@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h2>Liste des utilisateurs</h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mb-3">Retour au tableau de bord</a>

    <div class="row gy-4">
        @foreach($users as $user)
        <div class="col-md-6 col-lg-4">
            <div class="card rounded-3 shadow-sm p-3">
                <div class="d-flex align-items-center mb-3">
                    <!-- Avatar cercle avec initiales -->
                    <div class="rounded-circle bg-light d-flex justify-content-center align-items-center" style="width:50px; height:50px; font-weight:bold; font-size:1.2rem; color:#6c757d;">
                        {{ strtoupper(substr($user->prenom, 0,1)) }}{{ strtoupper(substr($user->nom, 0,1)) }}
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <h5 class="mb-0">{{ $user->prenom }} {{ $user->nom }}</h5>
                    </div>
                    <!-- Badge statut actif -->
                </div>

                <!-- Email -->
                <p class="mb-1">
                    <i class="fas fa-envelope me-2 text-muted"></i>{{ $user->email }}
                </p>

                

                <!-- Badge rôle -->
                <div class="mb-3">
                    @if($user->is_admin)
                        <span class="badge bg-primary">Admin</span>
                    @else
                        <span class="badge bg-secondary">Utilisateur</span>
                    @endif
                </div>

                <!-- Statistiques utilisateur -->
                <div class="bg-light rounded-3 p-3 d-flex justify-content-between align-items-center mb-3">
                    <div class="text-center">
                    <h4 class="mb-0 text-primary">{{ $user->reservations_count }}</h4>
                        <small>Réservations</small>
                    </div>
                    <div class="text-center text-muted small">
                        <div>Crée le:</div>
                        <strong>{{ $user->created_at}}</strong>
                    </div>
                </div>

               

            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
/* Styles adaptatifs pour les cartes utilisateur */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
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

body.dark-mode .card h5 {
    color: #ffffff !important;
}

body.dark-mode .card .bg-light {
    background-color: #2a2a2a !important;
    border: 1px solid #444 !important;
}

body.dark-mode .card .text-primary {
    color: #4a9eff !important;
}

body.dark-mode .card .text-muted {
    color: #888 !important;
}

body.dark-mode .card strong {
    color: #ffffff !important;
}

/* Style pour les badges en mode sombre */
body.dark-mode .card .badge.bg-primary {
    background-color: #4a9eff !important;
    color: #ffffff !important;
}

body.dark-mode .card .badge.bg-secondary {
    background-color: #666 !important;
    color: #ffffff !important;
}

/* Style pour l'icône email en mode sombre */
body.dark-mode .card .fas.fa-envelope {
    color: #888 !important;
}

/* Style pour le titre de la page en mode sombre */
body.dark-mode h2 {
    color: #ffffff !important;
}

/* Style pour le bouton retour en mode sombre */
body.dark-mode .btn-primary {
    background-color: #4a9eff !important;
    border-color: #4a9eff !important;
}

body.dark-mode .btn-primary:hover {
    background-color: #3a8eef !important;
    border-color: #3a8eef !important;
}
</style>
@endsection
