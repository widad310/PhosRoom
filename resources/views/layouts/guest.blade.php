<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PhosRoom</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    :root {
      --primary-color: #2563eb;
      --secondary-color: #1e40af;
      --accent-color: #10b981;
      --light-gray: #f8fafc;
      --medium-gray: #e2e8f0;
      --dark-gray: #475569;
      --text-primary: #1e293b;
      --text-secondary: #64748b;
      --white: #ffffff;
      --success-color: #059669;
      --green-color: #10b981;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-image: url('https://images.pexels.com/photos/20390773/pexels-photo-20390773.jpeg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      color: var(--text-primary);
      line-height: 1.6;
      overflow-x: hidden;
      min-height: 100vh;
    }

    @keyframes slideInFromLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Navbar */
    .navbar {
      background-color: transparent !important;
      backdrop-filter: none !important;
      border-bottom: none !important;
      padding: 1rem 0;
    }

    .navbar .container {
      justify-content: flex-start;
    }

    .navbar-collapse {
      flex-grow: 0;
    }

    .navbar-brand {
      color: white !important;
      font-weight: 700;
      font-size: 1.8rem;
      margin-right: 2rem;
    }

    .navbar-nav {
      display: flex;
      align-items: center;
      gap: 1.5rem;
    }

    .navbar-nav .nav-item {
      margin-right: 0;
    }

    .navbar-nav .nav-link {
      color: white !important;
      font-weight: 500;
      font-size: 1rem;
      padding: 0.5rem 1rem;
      border-radius: 6px;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .navbar-nav .nav-link:hover {
      color: var(--green-color) !important;
      background-color: rgba(255, 255, 255, 0.1);
      transform: translateY(-1px);
    }

    .btn-outline-light {
      border: 2px solid white;
      color: white;
      font-weight: 600;
      padding: 0.5rem 1.5rem;
      border-radius: 8px;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .btn-outline-light:hover {
      background-color: white;
      color: var(--primary-color);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .navbar-toggler {
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    /* Content */
    .content-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 8rem 3rem 8rem;
    }

    .content-card {
      background-color: rgba(0, 0, 0, 0.5);
      color: var(--white);
      max-width: 700px;
      padding: 3rem;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
      width: 100%;
      animation: fadeInUp 0.8s ease-out 0.6s both;
      text-align: left;
    }

    .content-card h1 {
      font-size: 2.8rem;
      font-weight: 700;
      line-height: 1.2;
      color: #fff;
      margin-bottom: 1.5rem;
    }

    .content-card p {
      color: rgba(255, 255, 255, 0.9);
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
    }

    .content-card .lead {
      color: rgba(255, 255, 255, 0.9);
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
    }

    .content-card ul {
      color: rgba(255, 255, 255, 0.9);
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
    }

    .content-card ul li {
      margin-bottom: 0.8rem;
    }

    .content-card a {
      color: var(--green-color);
      text-decoration: none;
      font-weight: 600;
    }

    .content-card a:hover {
      color: white;
      text-decoration: underline;
    }

    @media (max-width: 768px) {
      .content-card {
        padding: 2rem;
      }
      
      .content-card h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="{{ route('welcome') }}">PhosRoom</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGuest" aria-controls="navbarGuest" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarGuest">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="{{ route('welcome') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">À propos</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('fonctionalite') }}">Fonctionnalités</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Se connecter</a></li>
            <li class="nav-item"><a class="btn btn-outline-light" href="{{ route('register') }}">S'inscrire</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="content-wrapper">
    <div class="content-card">
      @yield('content')
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 