<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bienvenue sur PhosRoom</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

  <style>
    :root {
      --primary-color: #2563eb;
      --secondary-color: #1e40af;
      --accent-color: #0ea5e9;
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
      background-color: transparent;
      color: var(--text-primary);
      line-height: 1.6;
      overflow-x: hidden;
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

    /* Top Bar */
    .top-bar {
    background-color: transparent; /* Plus de fond noir */
    backdrop-filter: none;         /* Aucun flou */
    padding: 0.5rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    height: 90px;
    z-index: 1100;
}


    .logo-container {
      display: flex;
      align-items: center;
      animation: slideInFromLeft 0.8s ease-out 0.2s both;
    }

    .logo {
      height: 90px;
      margin: 0;
      padding: 0;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .right-topbar-items {
      display: flex;
      gap: 1.5rem;
      align-items: center;
    }

    .right-topbar-items a {
      color: white;
      font-weight: 500;
      text-decoration: none;
    }

    .right-topbar-items a:hover {
      color: var(--accent-color);
    }

    /* Hero Section */
    .hero {
      padding: 8rem 3rem 8rem;
      background-image: url('https://images.pexels.com/photos/20390773/pexels-photo-20390773.jpeg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      position: relative;
      overflow: hidden;
      min-height: 100vh;
      display: flex;
      align-items: center;
    }

    .hero-content {
      max-width: 800px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .hero-text {
      animation: fadeInUp 0.8s ease-out 0.6s both;
      color: var(--white);
      max-width: 700px;
      background-color: rgba(0, 0, 0, 0.5);
      padding: 3rem;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
      text-align: left;
    }

    .hero-text h2 {
      font-size: 2.8rem;
      font-weight: 700;
      line-height: 1.2;
      color: #fff;
      margin-bottom: 1.5rem;
    }

    .hero-text p {
      color: rgba(255, 255, 255, 0.9);
      font-size: 1.2rem;
      margin-bottom: 1.5rem;
    }

    .green-text {
      color: var(--green-color);
      font-weight: 600;
    }

    .cta-buttons {
      display: flex;
      gap: 1.5rem;
      margin-top: 2.5rem;
      animation: fadeInUp 0.8s ease-out 1s both;
    }

    .cta-button {
      padding: 1rem 2rem;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-size: 1rem;
    }

    .primary-button {
      background-color: var(--white);
      color: var(--primary-color);
    }

    .secondary-button {
      background-color: transparent;
      color: var(--white);
      border: 2px solid var(--white);
    }

    .primary-button:hover {
      background-color: var(--light-gray);
      transform: translateY(-2px);
    }

    .secondary-button:hover {
      background-color: rgba(255, 255, 255, 0.1);
      transform: translateY(-2px);
    }

    footer {
      background-color: var(--dark-gray);
      color: var(--white);
      padding: 3rem 2rem;
      text-align: center;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      text-align: left;
    }

    .footer-section h3 {
      color: var(--white);
      margin-bottom: 1.5rem;
      font-size: 1.2rem;
    }

    .footer-section p, .footer-section a {
      color: rgba(255, 255, 255, 0.7);
      margin-bottom: 0.8rem;
      display: block;
      text-decoration: none;
      transition: color 0.3s;
    }

    .footer-section a:hover {
      color: var(--accent-color);
    }

    .social-icons {
      display: flex;
      gap: 1rem;
      margin-top: 1rem;
    }

    .social-icons a {
      color: var(--white);
      font-size: 1.5rem;
    }

    .copyright {
      margin-top: 2rem;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      color: rgba(255, 255, 255, 0.5);
      font-size: 0.9rem;
    }

    @media (max-width: 768px) {
      .top-bar {
        flex-direction: column;
        align-items: flex-start;
        height: auto;
        padding: 1rem;
      }

      .hero {
        padding: 6rem 1.5rem;
      }

      .hero-text {
        padding: 2rem;
      }

      .hero-text h2 {
        font-size: 2.2rem;
      }

      .hero-text p {
        font-size: 1.1rem;
      }

      .cta-buttons {
        flex-direction: column;
        gap: 1rem;
      }

      .footer-content {
        grid-template-columns: 1fr;
        text-align: center;
      }

      .social-icons {
        justify-content: center;
      }
    }

    @media (max-width: 480px) {
      .logo {
        height: 60px;
      }

      .hero-text h2 {
        font-size: 1.8rem;
      }

      .hero-text p {
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

  <!-- Topbar avec logo -->
  <div class="top-bar">
    <div class="logo-container">
      <img src="images/lg.png" alt="Logo_PhosRoom" class="logo" />
    </div>
    <div class="right-topbar-items">
      <a href="{{ route('about') }}">À propos</a>
      <a href="{{ route('fonctionalite') }}">Fonctionnalités</a>
      <a href="{{ route('contact') }}">Contact</a>
    </div>
  </div>

  <!-- Section Hero -->
  <section class="hero">
    <div class="hero-content">
      <div class="hero-text">
        <h2>Réservez vos <span class="green-text">salles</span> en toute simplicité</h2>
        <p>
          Système moderne de gestion des réservations de salles de réunion. Trouvez l'espace parfait pour vos équipes en quelques clics.
        </p>
        <div class="cta-buttons">
          <a href="{{ route('register') }}" class="cta-button primary-button">
            S'inscrire <span>→</span>
          </a>
          <a href="{{ route('login') }}" class="cta-button primary-button">
            Se connecter <span>→</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <h3>PhosRoom</h3>
        <p>La solution moderne pour la gestion et la réservation de vos espaces de travail.</p>
        <div class="social-icons">
          <a href="https://www.facebook.com/OCPGroupMA" target="_blank" rel="noopener"><i class="fab fa-facebook"></i></a>
          <a href="https://x.com/OCPgroup" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
          <a href="https://ma.linkedin.com/company/ocpgroup" target="_blank" rel="noopener"><i class="fab fa-linkedin"></i></a>
          <a href="https://www.instagram.com/ocpgroup.ma" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
              <div class="footer-section">
          <h3>Liens rapides</h3>
          <a href="{{ route('about') }}">À propos</a>
          <a href="{{ route('fonctionalite') }}">Fonctionnalités</a>
          <a href="{{ route('contact') }}">Contact</a>
        </div>
      <div class="footer-section">
        <h3>Contact</h3>
        <p><i class="fas fa-map-marker-alt"></i> 123 Rue de , Youssoufia</p>
        <p><i class="fas fa-phone"></i> +212 6 1 23 45 67 89</p>
        <p><i class="fas fa-envelope"></i> admin@phosroom.com</p>
      </div>
    </div>
    <div class="copyright">
      &copy; 2023 PhosRoom. Tous droits réservés.
    </div>
  </footer>
</body>
</html>
