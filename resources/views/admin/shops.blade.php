@extends('layouts.app')
@section('title', 'Gestion des Boutiques')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">
        <i class="bi bi-shop" style="color:var(--souk-orange)"></i>
        Gestion des Boutiques
    </h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Dashboard
    </a>
</div>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-7">
        <input type="text" name="search" class="form-control"
               placeholder="Rechercher une boutique..."
               value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Tous les statuts</option>
            <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
    <div class="col-md-1">
        <button class="btn btn-souk w-100">Filtrer</button>
    </div>
    <div class="col-md-1">
        <a href="{{ route('admin.shops') }}" class="btn btn-outline-secondary w-100">✕</a>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead style="background: var(--souk-dark); color: #fff;">
                <tr>
                    <th class="ps-3">#</th>
                    <th>Boutique</th>
                    <th>Catégorie</th>
                    <th>Vendeur</th>
                    <th>Statut</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shops as $shop)
                <tr>
                    <td class="ps-3 text-muted">{{ $shop->id }}</td>
                    <td>
                        <a href="{{ route('shops.show', $shop) }}" class="fw-semibold text-decoration-none">
                            {{ $shop->name }}
                        </a>
                        @if($shop->stall_number)
                            <br><small class="text-muted">Stand {{ $shop->stall_number }}</small>
                        @endif
                    </td>
                    <td><span class="badge badge-category">{{ $shop->category->name }}</span></td>
                    <td><small>{{ $shop->vendor->user->name }}</small></td>
                    <td>
                        <span class="badge {{ $shop->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $shop->status === 'active' ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-center">
                        {{-- Toggle status --}}
                        <form method="POST" action="{{ route('admin.shops.toggle', $shop) }}" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $shop->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }} me-1"
                                    title="{{ $shop->status === 'active' ? 'Désactiver' : 'Activer' }}">
                                <i class="bi bi-{{ $shop->status === 'active' ? 'pause' : 'play' }}-fill"></i>
                            </button>
                        </form>
                        {{-- Edit --}}
                        <a href="{{ route('shops.edit', $shop) }}"
                           class="btn btn-sm btn-outline-secondary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        {{-- Delete --}}
                        <form method="POST" action="{{ route('shops.destroy', $shop) }}"
                              class="d-inline"
                              onsubmit="return confirm('Supprimer cette boutique définitivement ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Aucune boutique trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $shops->withQueryString()->links() }}
</div>
@endsection
