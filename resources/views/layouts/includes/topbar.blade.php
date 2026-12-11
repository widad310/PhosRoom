<nav class="topbar d-flex justify-content-between align-items-center">
    <div>
        <button class="btn btn-outline-secondary btn-sm me-2" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    <div class="d-flex align-items-center gap-3">
        @if(auth()->check() && auth()->user()->is_admin == 0)
            <a href="{{ route('google.auth') }}" class="btn btn-outline-light btn-sm">
                <i class="fab fa-google me-1"></i> Connecter Google Calendar
            </a>
        @endif

        @php
            $notifications = auth()->check() 
                ? \App\Models\Notification::where('destinataire_id', auth()->id())
                    ->where('type', 'like', '%_user')
                    ->latest()
                    ->limit(5)
                    ->get() 
                : collect();
        @endphp
        @if(auth()->check())
            <div class="dropdown">
                <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell"></i>
                    <span class="badge bg-danger">{{ $notifications->count() }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdown" style="min-width: 320px;">
                    @forelse($notifications as $notif)
                        <li class="px-3 py-2 small">
                            <div class="fw-bold text-muted">{{ ucfirst(str_replace('_', ' ', $notif->type)) }}</div>
                            <div>{{ $notif->message }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ optional($notif->created_at)->format('d/m/Y H:i') }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                    @empty
                        <li class="px-3 py-2 text-muted">Aucune notification</li>
                    @endforelse
                    <li><a class="dropdown-item text-center" href="#">Voir toutes les notifications</a></li>
                </ul>
            </div>
        @endif

        <button class="btn btn-outline-dark btn-sm" id="themeToggle">
            <i class="fas fa-moon"></i>
        </button>
    </div>
</nav>
