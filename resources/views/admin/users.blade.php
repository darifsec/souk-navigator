@extends('layouts.app')
@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">
        <i class="bi bi-people-fill" style="color:var(--souk-orange)"></i>
        Gestion des Utilisateurs
    </h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Dashboard
    </a>
</div>

{{-- Search & filter --}}
<form method="GET" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control"
               placeholder="Rechercher par nom ou email..."
               value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">Tous les rôles</option>
            <option value="admin"   {{ request('role') === 'admin'   ? 'selected' : '' }}>Admin</option>
            <option value="vendor"  {{ request('role') === 'vendor'  ? 'selected' : '' }}>Vendeur</option>
            <option value="visitor" {{ request('role') === 'visitor' ? 'selected' : '' }}>Visiteur</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-souk w-100">Filtrer</button>
    </div>
    <div class="col-md-1">
        <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary w-100">✕</a>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background: var(--souk-dark); color: #fff;">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Inscrit le</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="ps-3 text-muted">{{ $user->id }}</td>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td><small>{{ $user->email }}</small></td>
                    <td>
                        <span class="badge {{
                            $user->role === 'admin'  ? 'bg-danger' :
                            ($user->role === 'vendor' ? 'bg-primary' : 'bg-secondary')
                        }}">{{ $user->role }}</span>
                    </td>
                    <td><small>{{ $user->created_at->format('d/m/Y') }}</small></td>
                    <td class="text-center">
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="btn btn-sm btn-outline-secondary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                              class="d-inline"
                              onsubmit="return confirm('Supprimer cet utilisateur ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Aucun utilisateur trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $users->withQueryString()->links() }}
</div>
@endsection
