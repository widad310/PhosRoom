@extends('layouts.user')

@section('content')
<div class="container-fluid">
  <div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10">
      <div class="card border-0 shadow-sm mb-4">
        <!-- Modification ici : bg-white au lieu de bg-ocp-green -->
        <div class="card-header bg-white py-3 border-bottom">
          <div class="d-flex align-items-center">
            <img src="{{ asset('images/ocp.png') }}" alt="OCP Logo" style="height: 30px; margin-right: 15px;">
            <!-- Modification ici : text-ocp-green pour le texte -->
            <h5 class="mb-0 text-ocp-green">Conversation avec le support OCP</h5>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="conversation-container p-3" style="max-height: 500px; overflow-y: auto; background-color: #f8f9fa;">
            @forelse($messages as $msg)
              <div class="message-wrapper mb-4 d-flex {{ $msg->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                <div class="message-content" style="max-width: 80%;">
                  <div class="d-flex align-items-center mb-1 {{ $msg->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                    @if($msg->sender_id === auth()->id())
                      <span class="badge bg-ocp-green rounded-pill px-3 py-1">
                        Vous
                      </span>
                    @else
                      <span class="badge bg-secondary rounded-pill px-3 py-1">
                        <i class="fas fa-headset me-1"></i> Support OCP
                      </span>
                    @endif
                    <small class="text-muted ms-2">{{ $msg->created_at?->format('d/m/Y H:i') }}</small>
                  </div>
                  <div class="p-3 rounded-3 shadow-sm {{ $msg->sender_id === auth()->id() ? 'bg-ocp-light-green text-dark' : 'bg-white border' }}">
                    {!! nl2br(e($msg->message)) !!}
                  </div>
                </div>
              </div>
            @empty
              <div class="text-center py-5">
                <i class="fas fa-envelope-open-text fa-3x text-muted mb-3"></i>
                <p class="text-muted">Aucun message échangé pour le moment</p>
                <small>Le support OCP vous répondra dans les plus brefs délais</small>
              </div>
            @endforelse
          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom">
          <h6 class="mb-0 text-ocp-green"><i class="fas fa-reply me-2"></i>Nouveau message</h6>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('users.contact.store') }}">
            @csrf
            <div class="mb-3">
              <label for="message" class="form-label text-ocp-green">Votre message</label>
              <textarea name="message" id="message" class="form-control @error('message') is-invalid @enderror" 
                        rows="4" placeholder="Décrivez votre demande en détail..." 
                        style="border-radius: 8px; border: 1px solid #ced4da;"></textarea>
              @error('message')
                <div class="invalid-feedback d-block">{{ $message }}</div>
              @enderror
            </div>
            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-ocp">
                <i class="fas fa-paper-plane me-2"></i> Envoyer
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .bg-ocp-green {
    background-color: #00A651 !important;
  }
  .bg-ocp-light-green {
    background-color: #E5F5EC !important;
    border: 1px solid #00A651 !important;
  }
  .text-ocp-green {
    color: #00A651 !important;
  }
  .btn-ocp {
    background-color: #00A651;
    color: white;
    border-radius: 8px;
    padding: 8px 20px;
    border: none;
    transition: all 0.3s;
  }
  .btn-ocp:hover {
    background-color: #008F45;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }
  .conversation-container::-webkit-scrollbar {
    width: 8px;
  }
  .conversation-container::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
  }
  .conversation-container::-webkit-scrollbar-thumb {
    background: #00A651;
    border-radius: 10px;
  }
  .card {
    border-radius: 12px !important;
    overflow: hidden;
  }
  /* Ajout pour une meilleure bordure */
  .border-bottom {
    border-bottom: 1px solid #dee2e6 !important;
  }
</style>
@endsection