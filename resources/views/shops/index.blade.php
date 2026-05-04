@extends('layouts.app')
@section('title', 'Toutes les boutiques')

@section('content')
{{-- Hero --}}
<div class="p-5 mb-4 rounded-4 text-white text-center" style="background: linear-gradient(135deg, #2c1a0e, #e07b39);">
    <h1 class="display-5 fw-bold">🏪 Souk El Had Navigator</h1>
    <p class="lead">Découvrez les meilleures boutiques et vendeurs du souk</p>

    {{-- Search bar --}}
    <form method="GET" action="{{ route('shops.index') }}" class="row g-2 justify-content-center mt-3">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control form-control-lg"
                   placeholder="Rechercher une boutique..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select form-select-lg">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-light btn-lg w-100" type="submit">
                <i class="bi bi-search"></i> Chercher
            </button>
        </div>
        @if(request('search') || request('category'))
        <div class="col-md-1">
            <a href="{{ route('shops.index') }}" class="btn btn-outline-light btn-lg w-100" title="Réinitialiser">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
        @endif
    </form>
</div>

{{-- Results count --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">
        {{ $shops->total() }} boutique(s) trouvée(s)
        @if(request('search')) pour "<strong>{{ request('search') }}</strong>" @endif
    </p>
    @auth
        @if(Auth::user()->isVendor() || Auth::user()->isAdmin())
        <a href="{{ route('shops.create') }}" class="btn btn-souk">
            <i class="bi bi-plus-circle"></i> Ajouter ma boutique
        </a>
        @endif
    @endauth
</div>

{{-- Shop grid --}}
@if($shops->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-shop" style="font-size: 4rem; color: #ccc;"></i>
        <h4 class="mt-3 text-muted">Aucune boutique trouvée</h4>
        <a href="{{ route('shops.index') }}" class="btn btn-souk mt-2">Voir toutes les boutiques</a>
    </div>
@else
    <div class="row g-4">
        @foreach($shops as $shop)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                {{-- Cover photo --}}
                <a href="{{ route('shops.show', $shop) }}">
                    @if($shop->coverPhoto)
                        <img src="{{ asset('storage/' . $shop->coverPhoto->path) }}"
                             class="card-img-top" style="height: 200px; object-fit: cover; border-radius: 12px 12px 0 0;"
                             alt="{{ $shop->name }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light"
                             style="height: 200px; border-radius: 12px 12px 0 0;">
                            <i class="bi bi-shop" style="font-size: 3rem; color: #ccc;"></i>
                        </div>
                    @endif
                </a>

                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge badge-category">{{ $shop->category->name }}</span>
                        @if($shop->average_rating)
                            <span class="text-warning fw-bold">
                                ⭐ {{ $shop->average_rating }}
                            </span>
                        @endif
                    </div>

                    <h5 class="card-title fw-bold">
                        <a href="{{ route('shops.show', $shop) }}" class="text-decoration-none text-dark">
                            {{ $shop->name }}
                        </a>
                    </h5>

                    <p class="card-text text-muted small flex-grow-1">
                        {{ Str::limit($shop->description, 80) }}
                    </p>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <small class="text-muted">
                            @if($shop->stall_number)
                                <i class="bi bi-geo-alt"></i> Stand {{ $shop->stall_number }}
                            @endif
                        </small>
                        <a href="{{ route('shops.show', $shop) }}" class="btn btn-souk btn-sm">
                            Voir <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                {{-- Edit/Delete for owner or admin --}}
                @auth
                    @if(Auth::user()->isAdmin() || (Auth::user()->vendor && Auth::user()->vendor->id === $shop->vendor_id))
                    <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-3">
                        <div class="d-flex gap-2">
                            <a href="{{ route('shops.edit', $shop) }}" class="btn btn-outline-secondary btn-sm flex-fill">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            <form method="POST" action="{{ route('shops.destroy', $shop) }}"
                                  onsubmit="return confirm('Supprimer cette boutique ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                @endauth
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $shops->withQueryString()->links() }}
    </div>
@endif
@endsection
