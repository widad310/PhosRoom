@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">📝 {{ __('messages.feedbacks') }}</h1>
        <div class="d-flex">
            <form action="{{ route('admin.feedback.index') }}" method="GET" class="me-2">
                <div class="input-group">
                    <select name="sort" class="form-select rounded-pill" onchange="this.form.submit()">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Plus récents</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Plus anciens</option>
                        <option value="highest" {{ request('sort') == 'highest' ? 'selected' : '' }}>Meilleures notes</option>
                        <option value="lowest" {{ request('sort') == 'lowest' ? 'selected' : '' }}>Moins bonnes notes</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    @if($feedbacks->count() > 0)
    <div class="row g-4">
        @foreach ($feedbacks as $feedback)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm hover-shadow transition-all rounded-4 overflow-hidden">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1">
                                    {{ $feedback->name ?? 'Utilisateur anonyme' }}
                                </h5>
                                <small class="text-muted">
                                    {{ $feedback->utilisateur->email ?? '' }}
                                </small>
                            </div>
                            <div class="badge bg-{{ $feedback->rating >= 4 ? 'success' : ($feedback->rating >= 3 ? 'warning' : 'danger') }} text-white rounded-pill px-3 py-1">
                                {{ $feedback->rating }}/5
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $feedback->rating ? 'text-warning' : 'text-secondary' }}"></i>
                            @endfor
                        </div>
                        
                        <div class="card-text flex-grow-1 bg-light p-3 rounded-3 mb-3">
                            <blockquote class="mb-0">
                                "{{ $feedback->message }}"
                            </blockquote>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>
                                {{ $feedback->created_at->diffForHumans() }}
                                ({{ $feedback->created_at->format('d/m/Y H:i') }})
                            </small>
                            
                            <form action="{{ route('admin.feedback.destroy', $feedback->id) }}" method="POST" 
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer ce feedback ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" title="Supprimer">
                                    <i class="far fa-trash-alt me-1"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $feedbacks->appends(request()->query())->links() }}
    </div>
    @else
    <div class="alert alert-info text-center py-4 rounded-4">
        <i class="fas fa-info-circle fa-2x mb-3"></i>
        <h4>{{ __('messages.no_feedbacks') }}</h4>
    </div>
    @endif
</div>

<style>
/* Styles adaptatifs pour les feedbacks */
.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

/* Mode sombre conditionnel */
body.dark-mode .card {
    background-color: #1e1e1e !important;
    border-color: #444 !important;
    color: #e0e0e0 !important;
}

body.dark-mode .card:hover {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3) !important;
    border-color: #555 !important;
}

body.dark-mode h1 {
    color: #ffffff !important;
}

body.dark-mode .form-select {
    background-color: #2a2a2a !important;
    color: #ffffff !important;
    border-color: #555 !important;
}

body.dark-mode .form-select:focus {
    background-color: #333 !important;
    color: #ffffff !important;
    border-color: #4a9eff !important;
    box-shadow: 0 0 0 0.2rem rgba(74, 158, 255, 0.25) !important;
}

body.dark-mode .card-title {
    color: #ffffff !important;
}

body.dark-mode .text-muted {
    color: #888 !important;
}

body.dark-mode .bg-light {
    background-color: #2a2a2a !important;
    border: 1px solid #444 !important;
}

body.dark-mode blockquote {
    color: #e0e0e0 !important;
}

body.dark-mode .btn-outline-danger {
    color: #dc3545 !important;
    border-color: #dc3545 !important;
}

body.dark-mode .btn-outline-danger:hover {
    background-color: #dc3545 !important;
    color: #ffffff !important;
}

body.dark-mode .alert {
    background-color: #1e1e1e !important;
    border-color: #444 !important;
    color: #e0e0e0 !important;
}

/* Style pour les badges en mode sombre */
body.dark-mode .badge.bg-success {
    background-color: #28a745 !important;
    color: #ffffff !important;
}

body.dark-mode .badge.bg-warning {
    background-color: #ffc107 !important;
    color: #000000 !important;
}

body.dark-mode .badge.bg-danger {
    background-color: #dc3545 !important;
    color: #ffffff !important;
}

/* Style pour les étoiles en mode sombre */
body.dark-mode .fas.fa-star.text-warning {
    color: #ffc107 !important;
}

body.dark-mode .fas.fa-star.text-secondary {
    color: #6c757d !important;
}

    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .transition-all {
        transition: all 0.3s ease;
    }
    .card-title {
        font-weight: 600;
    }
    blockquote {
        font-style: italic;
        position: relative;
    }
    blockquote::before {
        content: '"';
        font-size: 2em;
        color: #dee2e6;
        position: absolute;
        left: -15px;
        top: -10px;
    }
    .card {
        border-radius: 1rem !important;
    }
    .bg-light {
        background-color: #f8f9fa !important;
    }
    .btn-outline-danger {
        transition: all 0.2s ease;
    }
    .btn-outline-danger:hover {
        background-color: var(--bs-danger);
        color: white !important;
    }
</style>
@endsection