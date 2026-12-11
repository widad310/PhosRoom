<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin - @yield('title', __('messages.dashboard'))</title>

  <!-- Google Fonts Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/dark.css') }}">

  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <style>
    :root {
      --sidebar-width: 250px;
      --topbar-height: 60px;
      --primary-color: #009640; /* Vert OCP */
      --secondary-color: #f8f9fc;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--secondary-color);
      overflow-x: hidden;
      transition: background-color 0.3s ease, color 0.3s ease;
      color: #333;
    }

    .topbar {
      background-color: #fff !important;
      border-bottom: 1px solid #e3e6f0 !important;
      color: #333 !important;
    }

    .card {
      background-color: #fff !important;
      color: #333 !important;
      border-radius: 0.35rem;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
      margin-bottom: 1.5rem;
      border: none !important;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .card-header {
      background-color: var(--secondary-color);
      border-bottom: 1px solid #e3e6f0;
      padding: 1rem 1.35rem;
      font-weight: 600;
      color: var(--primary-color);
    }

    body.dark-mode {
      background-color: #121212 !important;
      color: #eee !important;
    }

    body.dark-mode .topbar,
    body.dark-mode .card-header {
      background-color: #222 !important;
      color: var(--primary-color) !important;
      border-color: #444 !important;
    }

    body.dark-mode .sidebar {
      background-color: #1e1e1e !important;
      color: #ccc !important;
      border-color: #333 !important;
      box-shadow: 2px 0 10px rgba(0,0,0,0.3) !important;
    }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-width);
      min-height: 100vh;
      background-color: #fff;
      color: #333;
      position: fixed;
      top: var(--topbar-height);
      left: 0;
      z-index: 1000;
      border-right: 1px solid #e3e6f0;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
      transition: all 0.3s ease-in-out;
    }

    /* Sidebar Content */
    .sidebar-content {
      height: calc(100vh - var(--topbar-height));
      overflow-y: auto;
      padding-bottom: 1rem;
    }

    /* Sidebar Scrollbar */
    .sidebar-content::-webkit-scrollbar {
      width: 5px;
    }

    .sidebar-content::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    .sidebar-content::-webkit-scrollbar-thumb {
      background: #888;
      border-radius: 10px;
    }

    body.dark-mode .sidebar-content::-webkit-scrollbar-track {
      background: #333;
    }

    body.dark-mode .sidebar-content::-webkit-scrollbar-thumb {
      background: #555;
    }

    /* Sidebar Links */
    .sidebar .nav-link {
      color: #2c3e50;
      transition: color 0.3s ease, background-color 0.3s ease;
      padding: 0.75rem 1.5rem;
      margin: 0.25rem 0.5rem;
      border-radius: 0.25rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .sidebar .nav-link i {
      width: 1.25rem;
      text-align: center;
    }

    /* Hover avec couleur vert OCP */
    .sidebar .nav-link:hover {
      color: var(--primary-color);
      background-color: #d0f0d6;
    }

    .sidebar .nav-link.active {
      color: white !important;
      background-color: var(--primary-color) !important;
    }

    body.dark-mode .nav-link {
      color: #bbb !important;
    }

    body.dark-mode .nav-link:hover,
    body.dark-mode .nav-link.active {
      color: white !important;
      background-color: var(--primary-color) !important;
    }

    /* Section Dividers */
    .nav-divider {
      color: #6c757d;
      font-size: 0.75rem;
      text-transform: uppercase;
      font-weight: 600;
      padding: 1.5rem 1rem 0.5rem;
      margin-top: 1rem;
      border-top: 1px solid rgba(0,0,0,0.1);
    }

    body.dark-mode .nav-divider {
      color: #aaa;
      border-top-color: rgba(255,255,255,0.1);
    }

    /* Submenu */
    .has-submenu {
      position: relative;
    }

    .submenu {
      list-style: none;
      padding-left: 2.5rem;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }

    .has-submenu.active .submenu {
      max-height: 500px;
    }

    .submenu-toggle {
      margin-left: auto;
      transition: transform 0.3s ease;
    }

    .has-submenu.active .submenu-toggle {
      transform: rotate(180deg);
    }

    /* Collapsed State */
    .sidebar.collapsed {
      margin-left: -var(--sidebar-width);
    }

    /* Sidebar Brand */
    .sidebar-brand {
      height: var(--topbar-height);
      background-color: #fff;
      color: var(--primary-color);
      font-weight: 800;
      font-size: 1.2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      position: fixed;
      top: 0;
      left: 0;
      width: var(--sidebar-width);
      z-index: 1001;
      border-bottom: 1px solid #e3e6f0;
      transition: margin 0.3s ease;
    }

    .sidebar-brand.collapsed {
      margin-left: -var(--sidebar-width);
    }

    /* Main Content */
    .main-content {
      margin-left: var(--sidebar-width);
      margin-top: var(--topbar-height);
      padding: 1.5rem;
      min-height: calc(100vh - var(--topbar-height));
      transition: margin 0.3s ease;
    }

    .main-content.expanded {
      margin-left: 0;
    }

    /* Topbar */
    .topbar {
      height: var(--topbar-height);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      display: flex;
      align-items: center;
      padding: 0 1.5rem;
      z-index: 999;
    }

    .sidebar-toggle {
      background: none;
      border: none;
      font-size: 1.2rem;
      color: #5a5c69;
      cursor: pointer;
      padding: 0.5rem;
      border-radius: 0.35rem;
      margin-right: 1rem;
    }

    .sidebar-toggle:hover {
      background-color: var(--secondary-color);
      color: var(--primary-color);
    }

    /* Mobile Overlay */
    .sidebar-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0,0,0,0.5);
      z-index: 999;
      display: none;
    }
    
    .sidebar-overlay.active {
      display: block;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .sidebar,
      .sidebar-brand {
        margin-left: -var(--sidebar-width);
      }

      .sidebar.active,
      .sidebar-brand.active {
        margin-left: 0;
      }

      .main-content {
        margin-left: 0;
      }

      .main-content.active {
        margin-left: var(--sidebar-width);
      }
    }

    /* Dark Mode Form Elements */
    body.dark-mode input,
    body.dark-mode select,
    body.dark-mode textarea {
      background-color: #222 !important;
      color: #eee !important;
      border: 1px solid #444 !important;
    }

    body.dark-mode .card {
      background-color: #1e1e1e !important;
      color: #ddd !important;
      border: 1px solid #333 !important;
      box-shadow: 0 0 15px rgba(0,0,0,0.7) !important;
    }
  </style>
  @stack('styles')
</head>

<body class="{{ session('theme', 'light') === 'dark' ? 'dark-mode' : '' }}">

  <!-- Topbar -->
  <nav class="topbar navbar navbar-expand navbar-light">
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="{{ __('messages.toggle_sidebar') }}">
      <i class="fas fa-bars"></i>
    </button>

    <div class="d-md-none">
      <span class="navbar-brand mb-0 h1">PhosRoom</span>
    </div>

    <div class="flex-grow-1"></div>

    <div class="d-flex align-items-center gap-4">
      <div class="d-flex align-items-center">
        <i class="fas fa-adjust fa-sm fa-fw me-2 text-gray-400"></i>
        <div class="form-check form-switch m-0">
          <input class="form-check-input" type="checkbox" id="themeSwitcher" @if(session('theme') == 'dark') checked @endif>
        </div>
      </div>

      <div class="d-flex align-items-center">
        <i class="fas fa-language fa-sm fa-fw me-2 text-gray-400"></i>
        <select id="languageSwitcher" class="form-select form-select-sm" style="width: 90px;">
          <option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>FR</option>
          <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>EN</option>
        </select>
      </div>

      @php
        $notifications = auth()->check() ? \App\Models\Notification::where('destinataire_id', auth()->id())
          ->where('type', 'like', '%admin%')
          ->whereNull('read_at')
          ->latest()
          ->limit(5)
          ->get() : collect();
      @endphp
      @if(auth()->check())
        <div class="dropdown">
          <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" id="notifDropdownAdmin" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-bell"></i>
            <span class="badge bg-danger">{{ $notifications->count() }}</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notifDropdownAdmin" style="min-width: 320px;">
            @forelse($notifications as $notif)
              <li class="px-3 py-2 small">
                <a href="#" class="dropdown-item text-decoration-none" data-notification-id="{{ $notif->id }}">
                  <div class="fw-bold text-muted">{{ ucfirst(str_replace('_', ' ', $notif->type)) }}</div>
                  <div>{{ $notif->message }}</div>
                  <div class="text-muted" style="font-size: 0.75rem;">{{ optional($notif->created_at)->format('d/m/Y H:i') }}</div>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
            @empty
              <li class="px-3 py-2 text-muted">Aucune notification</li>
            @endforelse
            <li><a class="dropdown-item text-center" href="{{ route('admin.inbox.index') }}"><i class="fas fa-inbox me-1"></i> Boîte de réception</a></li>
          </ul>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Marquer les notifications comme lues quand on clique dessus
            const notificationItems = document.querySelectorAll('#notifDropdownAdmin .dropdown-item:not(:last-child)');
            notificationItems.forEach(item => {
                item.addEventListener('click', function() {
                    const notificationId = this.dataset.notificationId;
                    if (notificationId) {
                        fetch(`/admin/notifications/${notificationId}/read`, {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Content-Type': 'application/json',
                            },
                        }).then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Mettre à jour le compteur
                                const badge = document.querySelector('#notifDropdownAdmin .badge');
                                const currentCount = parseInt(badge.textContent);
                                if (currentCount > 0) {
                                    badge.textContent = currentCount - 1;
                                }
                            }
                        });
                    }
                });
            });
        });
        </script>
      @endif

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="dropdown-item text-danger" style="border:none; background:none;">
          <i class="fas fa-sign-out-alt"></i><span>{{ __('messages.logout') }}</span>
        </button>
      </form>
    </div>
  </nav>

  <!-- Sidebar Brand -->
  <div class="sidebar-brand">
    <div class="sidebar-brand-icon"><i class="fas fa-building"></i></div>
    <div class="sidebar-brand-text mx-3">PhosRoom</div>
  </div>
  <!-- Sidebar -->
  <nav class="sidebar">
    <div class="sidebar-content">
      <ul class="nav flex-column">
        <li class="nav-divider">{{ __('Navigation') }}</li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fas fa-fw fa-home"></i> {{ __('messages.dashboard') }}</a></li>
        
        <li class="nav-divider">{{ __('messages.management') }}</li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}" href="{{ route('admin.rooms.index') }}"><i class="fas fa-fw fa-door-open"></i> {{ __('messages.rooms') }}</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.equipments.*') ? 'active' : '' }}" href="{{ route('admin.equipments.index') }}"><i class="fas fa-fw fa-tools"></i> {{ __('messages.equipments') }}</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="fas fa-fw fa-users"></i> {{ __('messages.users') }}</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}" href="{{ route('admin.reservations.index') }}"><i class="fas fa-fw fa-calendar-check"></i> {{ __('messages.reservations') }}</a></li>
        
        <li class="nav-divider">{{ __('messages.reports') }}</li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.historique.*') ? 'active' : '' }}" href="{{ route('admin.historique.index') }}"><i class="fas fa-fw fa-history"></i> {{ __('messages.history') }}</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.statistiques.*') ? 'active' : '' }}" href="{{ route('admin.statistiques.index') }}"><i class="fas fa-fw fa-chart-bar"></i> {{ __('messages.statistics') }}</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.create') }}"><i class="fas fa-fw fa-file-alt"></i> {{ __('messages.reports') }}</a></li>
          
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.feedback.*') ? 'active' : '' }}" href="{{ route('admin.feedback.index') }}">
            <i class="fas fa-fw fa-comments"></i> Feedbacks
          </a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.inbox.*') ? 'active' : '' }}" href="{{ route('admin.inbox.index') }}">
            <i class="fas fa-fw fa-inbox"></i> Boîte de réception
          </a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- Mobile Overlay -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- Main Content -->
  <div class="main-content">
    @yield('content')
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Sidebar Toggle
    const toggleButton = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    const sidebarBrand = document.querySelector('.sidebar-brand');
    const mainContent = document.querySelector('.main-content');
    const icon = toggleButton.querySelector('i');
    const overlay = document.getElementById('sidebarOverlay');

    // Toggle sidebar
    toggleButton.addEventListener('click', function () {
      sidebar.classList.toggle('collapsed');
      sidebarBrand.classList.toggle('collapsed');
      mainContent.classList.toggle('expanded');
      icon.classList.toggle('fa-bars');
      icon.classList.toggle('fa-times');

      // Handle overlay on mobile
      if (window.innerWidth <= 768) {
        overlay.classList.toggle('active');
      }

      // Save state
      const isCollapsed = sidebar.classList.contains('collapsed');
      localStorage.setItem('sidebarCollapsed', isCollapsed ? 'true' : 'false');
    });

    // Close sidebar when clicking overlay (mobile)
    overlay.addEventListener('click', function() {
      sidebar.classList.add('collapsed');
      sidebarBrand.classList.add('collapsed');
      mainContent.classList.remove('expanded'); // correction
      icon.classList.remove('fa-times');
      icon.classList.add('fa-bars');
      overlay.classList.remove('active');
    });

    // Initialize sidebar state
    window.addEventListener('DOMContentLoaded', () => {
      if (localStorage.getItem('sidebarCollapsed') === 'true') {
        sidebar.classList.add('collapsed');
        sidebarBrand.classList.add('collapsed');
        mainContent.classList.add('expanded');
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
        overlay.classList.remove('active');
      } else {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
        if (window.innerWidth <= 768) {
          overlay.classList.add('active');
        } else {
          overlay.classList.remove('active');
        }
      }
    });

    // Submenu toggle
    document.querySelectorAll('.has-submenu > .nav-link').forEach(item => {
      item.addEventListener('click', function(e) {
        if (window.innerWidth > 768) {
          e.preventDefault();
          const parent = this.parentElement;
          parent.classList.toggle('active');
        }
      });
    });

    // Theme switcher
    document.getElementById('themeSwitcher').addEventListener('change', function () {
      const theme = this.checked ? 'dark' : 'light';
      fetch('/set-theme', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ theme: theme })
      }).then(() => location.reload());
    });

    // Language switcher
    document.getElementById('languageSwitcher').addEventListener('change', function () {
      const lang = this.value;
      fetch('/set-language', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ language: lang })
      }).then(() => location.reload());
    });

    // Handle window resize
    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        overlay.classList.remove('active');
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
