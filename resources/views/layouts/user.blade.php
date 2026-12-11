<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>PhosRoom</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome & Bootstrap Icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.min.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --topbar-height: 80px;
      --ocp-green: #007A33;
      --ocp-green-dark: #004d1a;
      --transition-speed: 0.3s;
    }

    * {margin: 0; padding: 0; box-sizing: border-box;}

    body {
      font-family: 'Inter', sans-serif;
      background: url('https://images.pexels.com/photos/2101140/pexels-photo-2101140.jpeg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      padding-top: var(--topbar-height);
      transition: all var(--transition-speed) ease;
      color: #f1f1f1;
    }

    /* TOPBAR */
    .topbar {
      position: fixed;
      top: 0; left: 0; right: 0;
      height: var(--topbar-height);
      background-color: var(--ocp-green) !important;
      border-bottom: 2px solid var(--ocp-green-dark);
      color: white !important;
      z-index: 1030;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
    }

    .topbar .platform-name,
    .topbar .nav-link,
    .topbar .nav-link i,
    .topbar .nav-link span {
      color: white !important;
    }

    .topbar-left .platform-name {
      font-size: 1.5rem;
      font-weight: 700;
      text-decoration: none;
      letter-spacing: -0.5px;
    }

    .topbar-left .platform-name:hover {
      color: #a6d785 !important;
    }

    .topbar-nav {
      display: flex;
      align-items: center;
      gap: 1rem;
      flex-grow: 1;
      justify-content: center;
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 0.7rem 1.2rem;
      font-weight: 500;
      text-decoration: none;
      border-radius: 8px;
      font-size: 0.9rem;
      color: white !important;
    }

    .nav-link:hover {
      background-color: rgba(0, 122, 51, 0.8);
      color: #cdeac0 !important;
    }

    .nav-link.active {
      background-color: rgba(0, 122, 51, 0.9);
      box-shadow: 0 2px 8px rgba(0, 77, 26, 0.8);
    }

    .topbar-actions {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .language-switcher {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 0.5rem 1rem;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      color: white;
    }

    .language-switcher a {
      text-decoration: none;
      font-weight: 500;
      font-size: 0.85rem;
      color: white;
    }

    .language-switcher a.active {font-weight: 600;}
    .language-switcher a:hover {color: #cdeac0 !important;}

    .main-content {
      padding: 2rem;
      min-height: calc(100vh - var(--topbar-height));
    }

    @media (max-width: 768px) {
      .topbar {flex-wrap: wrap; justify-content: center;}
      .topbar-nav {flex-wrap: wrap; justify-content: center; margin-top: 0.5rem;}
    }
  </style>
</head>
<body>
  <nav class="topbar">
    <div class="topbar-left">
      <a href="{{ route('user.dashboard') }}" class="platform-name">PhosRoom</a>
    </div>

    <div class="topbar-nav">
      <a href="{{ route('user.dashboard') }}" class="nav-link {{ Request::routeIs('user.dashboard') ? 'active' : '' }}">
        <i class="fas fa-home"></i><span>{{ __('dashboard.home') }}</span>
      </a>
      <a href="{{ route('users.reservations.index') }}" class="nav-link {{ Request::routeIs('users.reservations.*') ? 'active' : '' }}">
        <i class="fas fa-calendar-alt"></i><span>{{ __('dashboard.réservations') }}</span>
      </a>
      <a href="{{ route('users.room.index') }}" class="nav-link {{ Request::routeIs('users.rooms.*') ? 'active' : '' }}">
        <i class="fas fa-building"></i><span>{{ __('dashboard.rooms') }}</span>
      </a>
      <a href="{{ route('users.feedback.index') }}" class="nav-link {{ Request::routeIs('users.feedback.index') ? 'active' : '' }}">
        <i class="fas fa-comment-alt"></i><span>Feedback</span>
      </a>
      <a href="{{ route('users.profile') }}" class="nav-link {{ Request::routeIs('users.profile') ? 'active' : '' }}">
        <i class="fas fa-user-circle"></i><span>Profil</span>
      </a>
    </div>

    <div class="topbar-actions">
      <div class="language-switcher">
        <a href="{{ route('lang.switch', 'fr') }}" class="{{ app()->getLocale() == 'fr' ? 'active' : '' }}">
          <i class="fas fa-globe"></i><span>FR</span>
        </a>
        <span>|</span>
        <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">
          <span>EN</span>
        </a>
      </div>

      <!-- Bouton contacter admin -->
      <a href="{{ route('users.contact.index') }}" class="nav-link" style="background: rgba(255,255,255,0.2); border-radius: 8px;">
        <i class="fas fa-envelope"></i>
        <span>Contacter Admin</span>
      </a>

      <!-- Bouton déconnexion -->
      <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
        @csrf
        <button type="submit" class="nav-link" style="background: rgba(255,255,255,0.2); border: none; border-radius: 8px; cursor: pointer;">
          <i class="fas fa-sign-out-alt"></i>
          <span>Déconnexion</span>
        </button>
      </form>
    </div>
  </nav>

  <main class="main-content">
    @yield('content')
  </main>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
