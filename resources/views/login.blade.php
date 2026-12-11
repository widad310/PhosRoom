<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Connexion - PhosRoom</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    :root {
      --primary-color: rgba(37, 99, 235, 0.9);
      --secondary-color: rgba(30, 64, 175, 0.9);
      --accent-color: rgba(14, 165, 233, 0.9);
      --light-gray: rgba(248, 250, 252, 0.7);
      --medium-gray: rgba(226, 232, 240, 0.5);
      --dark-gray: rgba(71, 85, 105, 0.8);
      --text-primary: rgba(30, 41, 59, 0.9);
      --text-secondary: rgba(100, 116, 139, 0.8);
      --white: rgba(255, 255, 255, 0.95);
      --success-color: rgba(5, 150, 105, 0.9);
      --border-radius: 25px;
      --box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      color: var(--white);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2rem;
      background-image: url('https://images.pexels.com/photos/20390773/pexels-photo-20390773.jpeg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      animation: fadeIn 1.2s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    /* Top-bar transparente */
    .top-bar {
      background-color: transparent;
      backdrop-filter: none;
      padding: 0.5rem 2rem;
      display: flex;
      align-items: center;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 90px;
      z-index: 1100;
    }

    .logo-container {
      position: relative;
      z-index: 10;
      animation: slideInFromLeft 0.8s ease-out 0.2s both;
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

    .logo {
      height: 90px;
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
      transition: all 0.4s ease;
    }

    .logo:hover {
      transform: scale(1.05) rotate(-5deg);
      filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.3));
    }

    .container {
  background-color: rgba(0, 0, 0, 0.25); /* noir transparent */
  backdrop-filter: blur(12px); /* effet flou sur l’arrière */
  border-radius: var(--border-radius);
  box-shadow: var(--box-shadow);
  width: 100%;
  max-width: 500px;
  padding: 2.5rem;
  border: 1px solid rgba(255, 255, 255, 0.1);
  transform: translateY(0);
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  animation: slideUp 0.8s ease-out 0.2s both;
  margin-top: 100px;
}


    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .container:hover {
  background-color: rgba(0, 0, 0, 0.35); /* noir un peu plus intense au survol */
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
  transform: translateY(-5px);
}


    .title {
      font-size: 2rem;
      color: var(--white);
      margin-bottom: 1.8rem;
      text-align: center;
      font-weight: 600;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
      letter-spacing: 0.5px;
    }

    .input-field {
      margin-bottom: 1.8rem;
      position: relative;
    }

    .input-field i {
      position: absolute;
      top: 50%;
      left: 20px;
      transform: translateY(-50%);
      color: var(--white);
      opacity: 0.85;
      transition: all 0.3s ease;
    }

    .input-field input {
      width: 100%;
      padding: 16px 20px 16px 55px;
      border: 1px solid rgba(255, 255, 255, 0.25);
      border-radius: 15px;
      font-size: 1rem;
      outline: none;
      transition: all 0.3s ease;
      background-color: rgba(255, 255, 255, 0.15);
      color: var(--white);
      backdrop-filter: blur(5px);
      font-weight: 500;
    }

    .input-field input::placeholder {
      color: rgba(255, 255, 255, 0.7);
      font-weight: 400;
    }

    .input-field input:focus {
      border-color: rgba(255, 255, 255, 0.5);
      background-color: rgba(255, 255, 255, 0.25);
      box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.15);
      transform: scale(1.02);
    }

    .input-field input:focus + i {
      transform: translateY(-50%) scale(1.1);
      opacity: 1;
    }

    .btn {
      width: 100%;
      padding: 16px;
      border: none;
      border-radius: 15px;
      background: linear-gradient(135deg, #198754, #157347); /* vert foncé Bootstrap */
      color: var(--white);
      font-weight: 600;
      font-size: 1.05rem;
      cursor: pointer;
      transition: all 0.4s ease;
      margin-top: 1.5rem;
      box-shadow: 0 4px 20px rgba(25, 135, 84, 0.3);
      position: relative;
      overflow: hidden;
      letter-spacing: 0.5px;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }

    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(25, 135, 84, 0.4);
      background: linear-gradient(135deg, #157347, #198754);
    }

    .btn:active {
      transform: translateY(1px);
    }

    .btn::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: all 0.6s ease;
    }

    .btn:hover::after {
      left: 100%;
    }

    .login-link {
      text-align: center;
      margin-top: 2rem;
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.95rem;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }

    .login-link a {
      color: var(--white);
      text-decoration: none;
      font-weight: 500;
      position: relative;
      transition: all 0.3s ease;
    }

    .login-link a::after {
      content: '';
      position: absolute;
      bottom: -3px;
      left: 0;
      width: 0;
      height: 2px;
      background-color: var(--white);
      transition: width 0.4s ease;
    }

    .login-link a:hover::after {
      width: 100%;
    }

    .error-message {
      color: #ff9e9e;
      font-size: 0.85rem;
      margin-top: 0.5rem;
      background-color: rgba(255, 0, 0, 0.15);
      padding: 4px 10px;
      border-radius: 8px;
      display: inline-block;
    }

    @media (max-width: 768px) {
      .container {
        padding: 2rem 1.5rem;
        max-width: 95%;
        margin-top: 100px;
      }

      .title {
        font-size: 1.8rem;
      }

      body {
        padding: 1rem;
      }

      .logo {
        height: 70px;
      }
    }

    @media (max-width: 480px) {
      .container {
        padding: 1.8rem 1.2rem;
        border-radius: 20px;
      }

      .input-field input {
        padding: 14px 16px 14px 50px;
      }

      .logo {
        height: 60px;
      }
    }
  </style>
</head>
<body>

  <!-- Top-bar transparente avec logo -->
  <div class="top-bar">
    <div class="logo-container">
      <img src="{{ asset('images/lg.png') }}" alt="Logo PhosRoom" class="logo">
    </div>
  </div>

  <!-- Formulaire de connexion -->
  <div class="container">
    <form action="{{ route('login.custom') }}" method="POST" class="sign-in-form">
      @csrf
      <h2 class="title">Connexion</h2>

      @if(session('error'))
        <div class="error-message">
          {{ session('error') }}
        </div>
      @endif

      <div class="input-field">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
        @error('email')
          <span class="error-message">{{ $message }}</span>
        @enderror
      </div>

      <div class="input-field">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Mot de passe" required />
        @error('password')
          <span class="error-message">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="btn">Se connecter</button>

      <p class="login-link">
        Pas encore inscrit ? <a href="{{ route('register') }}">Créer un compte</a>
      </p>
    </form>
  </div>

</body>
</html>
