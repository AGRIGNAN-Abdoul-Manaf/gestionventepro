<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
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
      background-color: #2a5298;
      border: none;
      border-radius: 10px;
      transition: 0.3s;
    }
    .btn-primary:hover {
      background-color: #1e3c72;
    }
    a {
      text-decoration: none;
      color: #2a5298;
    }
  </style>
</head>
<body>
  <div class="card p-4">
    <div class="card-header">
      <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
      <h4>Créer un compte</h4>
    </div>
    <div class="card-body">
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
          <label for="name" class="form-label">Nom complet</label>
          <input type="text" name="name" class="form-control" placeholder="Entrez votre nom complet" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Adresse email</label>
          <input type="email" name="email" class="form-control" placeholder="exemple@mail.com" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control" placeholder="********" required>
        </div>

        <div class="mb-3">
          <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
          <input type="password" name="password_confirmation" class="form-control" placeholder="********" required>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-2">S'inscrire</button>
      </form>

      <div class="text-center mt-3">
        <small>Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></small>
      </div>
    </div>
  </div>
</body>
</html>
