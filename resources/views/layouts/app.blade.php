<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Gestion Ventes Pro - @yield('title')</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
  <div class="app">
    <aside class="sidebar">
      <div class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
        <h3>Gestion Ventes Pro</h3>
      </div>
      <nav>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('categories.index') }}">Catégories</a>
        <a href="{{ route('products.index') }}">Produits</a>
        <a href="{{ route('clients.index') }}">Clients</a>
        <a href="{{ route('sales.index') }}">Ventes</a>
        <a href="{{ route('reports.index') }}">Rapports</a>
        <a href="{{ route('profile.edit') }}">Profil</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button class="linkbtn" type="submit">Déconnexion</button></form>
      </nav>
    </aside>

    <div class="main">
      <header>
        <div class="header-left"><h2>@yield('title','Tableau de bord')</h2></div>
        <div class="header-right">Utilisateur : {{ auth()->user()->name ?? '—' }}</div>
      </header>

      <section class="content">
        @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @yield('content')
      </section>
    </div>
  </div>
</body>
</html>
