<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inscription - PhosRoom</title>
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

    .logo-container {
      position: absolute;
      top: 30px;
      left: 30px;
      z-index: 10;
      text-align: left;
      animation: slideInFromLeft 0.8s ease-out 0.2s both;
    }

    .logo {
      height: 80px;
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
      transition: all 0.4s ease;
    }

    .logo:hover {
      transform: scale(1.05) rotate(-5deg);
      filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.3));
    }

    .container {
  background-color: rgba(0, 0, 0, 0.25); /* noir transparent */
  backdrop-filter: blur(12px); /* flou sur l’arrière-plan */
  border-radius: var(--border-radius);
  box-shadow: var(--box-shadow);
  width: 100%;
  max-width: 500px;
  padding: 2.5rem;
  border: 1px solid rgba(255, 255, 255, 0.1);
  transform: translateY(0);
  transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  animation: slideUp 0.8s ease-out 0.2s both;
  margin-top: 60px;
}

.container:hover {
  background-color: rgba(0, 0, 0, 0.35); /* plus foncé au hover */
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.25);
  transform: translateY(-5px);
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
      background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
      color: var(--white);
      font-weight: 600;
      font-size: 1.05rem;
      cursor: pointer;
      transition: all 0.4s ease;
      margin-top: 1.5rem;
      box-shadow: 0 4px 20px rgba(37, 99, 235, 0.3);
      position: relative;
      overflow: hidden;
      letter-spacing: 0.5px;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }

    .btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
      background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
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
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
      animation: shake 0.6s ease;
      display: inline-block;
      background-color: rgba(255, 0, 0, 0.15);
      padding: 4px 10px;
      border-radius: 8px;
    }

    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-5px); }
      40%, 80% { transform: translateX(5px); }
    }

    @media (max-width: 768px) {
      .container {
        padding: 2rem 1.5rem;
        max-width: 95%;
        margin-top: 80px;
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
  <div class="logo-container">
    <img src="{{ asset('images/lg.png') }}" alt="Logo PhosRoom" class="logo">
  </div>

  <div class="container">
    <form action="{{ route('register.custom') }}" method="POST" class="sign-up-form">
      @csrf
      <h2 class="title">Créer un compte</h2>

      @if($errors->any())
        <div style="color: #ff9e9e; margin-bottom: 1.8rem; animation: fadeIn 0.6s ease; background-color: rgba(255, 0, 0, 0.1); padding: 12px; border-radius: 12px;">
          @foreach($errors->all() as $error)
            <p style="margin-bottom: 0.5rem;">{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <div class="input-field">
        <i class="fas fa-user"></i>
        <input type="text" name="nom" placeholder="Nom" value="{{ old('nom') }}" required />
        @error('nom')
          <span class="error-message">{{ $message }}</span>
        @enderror
      </div>

      <div class="input-field">
        <i class="fas fa-user"></i>
        <input type="text" name="prenom" placeholder="Prénom" value="{{ old('prenom') }}" required />
        @error('prenom')
          <span class="error-message">{{ $message }}</span>
        @enderror
      </div>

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
      </div>

      <div class="input-field">
        <i class="fas fa-lock"></i>
        <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required />
      </div>

      <button type="submit" class="btn">S'inscrire maintenant</button>

      <p class="login-link">
        Déjà membre ? <a href="{{ route('login') }}">Se connecter</a>
      </p>
    </form>
  </div>
</body>
</html>
