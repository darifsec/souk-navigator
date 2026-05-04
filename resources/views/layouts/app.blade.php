<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Souk El Had') }} - @yield('title', 'Découvrez les boutiques')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --souk-orange: #e07b39;
            --souk-dark:   #2c1a0e;
            --souk-light:  #fdf6ee;
        }
        body { background: var(--souk-light); font-family: 'Segoe UI', sans-serif; }
        .navbar { background: var(--souk-dark) !important; }
        .navbar-brand { color: var(--souk-orange) !important; font-weight: 700; font-size: 1.4rem; }
        .navbar-brand span { color: #fff; }
        .nav-link { color: #ccc !important; }
        .nav-link:hover { color: var(--souk-orange) !important; }
        .btn-souk { background: var(--souk-orange); color: #fff; border: none; }
        .btn-souk:hover { background: #c5692a; color: #fff; }
        .card { border: none; box-shadow: 0 2px 12px rgba(0,0,0,0.08); border-radius: 12px; }
        .badge-category { background: var(--souk-orange); color: #fff; font-size: .75rem; }
        footer { background: var(--souk-dark); color: #aaa; padding: 2rem 0; margin-top: 4rem; }
    </style>
    @stack('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            🏪 Souk El Had <span>Navigator</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shops.index') }}">
                        <i class="bi bi-shop"></i> Boutiques
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-souk btn-sm px-3" href="{{ route('register') }}">S'inscrire</a>
                    </li>
                @else
                    @if(Auth::user()->isVendor() || Auth::user()->isAdmin())
                    <li class="nav-item">
                        <a class="btn btn-souk btn-sm px-3" href="{{ route('shops.create') }}">
                            <i class="bi bi-plus-circle"></i> Ajouter boutique
                        </a>
                    </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

{{-- Flash messages --}}
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

{{-- Main content --}}
<main class="container py-4">
    @yield('content')
</main>

<footer>
    <div class="container text-center">
        <p class="mb-0">🏪 Souk El Had Navigator &copy; {{ date('Y') }} — ENSA Agadir</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
