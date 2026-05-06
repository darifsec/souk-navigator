@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">
        <i class="bi bi-speedometer2" style="color: var(--souk-orange)"></i>
        Dashboard Administrateur
    </h2>
    <span class="badge bg-danger fs-6">Admin</span>
</div>

{{-- Stats cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem; color: var(--souk-orange)">{{ $stats['users'] }}</div>
            <small class="text-muted">Utilisateurs</small>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem; color:#2980b9">{{ $stats['vendors'] }}</div>
            <small class="text-muted">Vendeurs</small>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem; color:#27ae60">{{ $stats['visitors'] }}</div>
            <small class="text-muted">Visiteurs</small>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem; color:#8e44ad">{{ $stats['shops'] }}</div>
            <small class="text-muted">Boutiques</small>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem; color:#27ae60">{{ $stats['active'] }}</div>
            <small class="text-muted">Actives</small>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div style="font-size:2rem; color:#c0392b">{{ $stats['inactive'] }}</div>
            <small class="text-muted">Inactives</small>
        </div>
    </div>
</div>

{{-- Quick links --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <a href="{{ route('admin.users') }}" class="btn btn-souk w-100 py-3">
            <i class="bi bi-people-fill fs-4"></i><br>
            Gérer les Utilisateurs
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('admin.shops') }}" class="btn btn-outline-secondary w-100 py-3">
            <i class="bi bi-shop fs-4"></i><br>
            Gérer les Boutiques
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Recent users --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-person-plus"></i> Derniers utilisateurs
                </h5>
                <table class="table table-sm table-hover">
                    <thead><tr><th>Nom</th><th>Email</th><th>Rôle</th></tr></thead>
                    <tbody>
                        @foreach($recentUsers as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td><small>{{ $user->email }}</small></td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : ($user->role === 'vendor' ? 'bg-primary' : 'bg-secondary') }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-souk">Voir tout</a>
            </div>
        </div>
    </div>

    {{-- Recent shops --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-shop"></i> Dernières boutiques
                </h5>
                <table class="table table-sm table-hover">
                    <thead><tr><th>Nom</th><th>Catégorie</th><th>Statut</th></tr></thead>
                    <tbody>
                        @foreach($recentShops as $shop)
                        <tr>
                            <td>
                                <a href="{{ route('shops.show', $shop) }}">{{ $shop->name }}</a>
                            </td>
                            <td><small>{{ $shop->category->name }}</small></td>
                            <td>
                                <span class="badge {{ $shop->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $shop->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('admin.shops') }}" class="btn btn-sm btn-souk">Voir tout</a>
            </div>
        </div>
    </div>
</div>
@endsection
