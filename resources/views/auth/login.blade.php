<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #2a5298, #1e3c72);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }
    .card {
      width: 400px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    .card-header {
      text-align: center;
      background: none;
      border: none;
    }
    .logo {
      width: 80px;
      margin-bottom: 10px;
    }
    .btn-primary {
      background-color: #1e3c72;
      border: none;
      border-radius: 10px;
      transition: 0.3s;
    }
    .btn-primary:hover {
      background-color: #2a5298;
    }
    a {
      text-decoration: none;
      color: #1e3c72;
    }
  </style>
</head>
<body>
  <div class="card p-4">
    <div class="card-header">
      <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
      <h4>Connexion</h4>
    </div>
    <div class="card-body">
      @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
          <label for="email" class="form-label">Adresse email</label>
          <input type="email" name="email" class="form-control" placeholder="exemple@mail.com" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control" placeholder="********" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-2">Se connecter</button>
      </form>

      <div class="text-center mt-3">
        <small>Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></small>
      </div>
    </div>
  </div>
</body>
</html>
