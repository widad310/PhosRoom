@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-envelope me-2"></i>Message de {{ $message->sender->nom }} {{ $message->sender->prenom }}
        </h1>
        <a href="{{ route('admin.inbox.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Message reçu -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Message reçu le {{ $message->created_at->format('d/m/Y à H:i') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>De :</strong> {{ $message->sender->nom }} {{ $message->sender->prenom }} ({{ $message->sender->email }})
                    </div>
                    <div class="mb-3">
                        <strong>Message :</strong>
                        <div class="mt-2 p-3 bg-light rounded">
                            {{ $message->message }}
                        </div>
                    </div>
                    @if($message->read_at)
                        <small class="text-muted">
                            <i class="fas fa-check-double text-success"></i> Lu le {{ $message->read_at->format('d/m/Y à H:i') }}
                        </small>
                    @endif
                </div>
            </div>

            <!-- Formulaire de réponse -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Répondre</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.inbox.reply', $message->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="message" class="form-label">Votre réponse</label>
                            <textarea name="message" id="message" rows="4" class="form-control @error('message') is-invalid @enderror" 
                                      placeholder="Tapez votre réponse..." required></textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-1"></i> Envoyer la réponse
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Informations sur l'expéditeur -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Informations sur l'expéditeur</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <strong>Nom :</strong> {{ $message->sender->nom }} {{ $message->sender->prenom }}
                    </div>
                    <div class="mb-2">
                        <strong>Email :</strong> {{ $message->sender->email }}
                    </div>
                    <div class="mb-2">
                        <strong>Membre depuis :</strong> {{ $message->sender->created_at->format('d/m/Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 