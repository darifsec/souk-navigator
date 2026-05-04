@extends('layouts.app')
@section('title', $shop->name)

@section('content')
<div class="row">
    {{-- Left: shop info --}}
    <div class="col-lg-8">
        {{-- Photos --}}
        @if($shop->photos->isNotEmpty())
        <div id="shopCarousel" class="carousel slide rounded-4 overflow-hidden mb-4" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($shop->photos as $i => $photo)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    <img src="{{ asset('storage/' . $photo->path) }}"
                         class="d-block w-100" style="height: 380px; object-fit: cover;"
                         alt="{{ $shop->name }}">
                </div>
                @endforeach
            </div>
            @if($shop->photos->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#shopCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#shopCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
            @endif
        </div>
        @else
        <div class="d-flex align-items-center justify-content-center bg-light rounded-4 mb-4"
             style="height: 300px;">
            <i class="bi bi-shop" style="font-size: 5rem; color: #ccc;"></i>
        </div>
        @endif

        {{-- Delete photos (owner/admin) --}}
        @auth
            @if(Auth::user()->isAdmin() || (Auth::user()->vendor && Auth::user()->vendor->id === $shop->vendor_id))
            @if($shop->photos->isNotEmpty())
            <div class="mb-4">
                <h6 class="text-muted">Gérer les photos</h6>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($shop->photos as $photo)
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $photo->path) }}"
                             style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                        <form method="POST" action="{{ route('photos.destroy', $photo) }}"
                              onsubmit="return confirm('Supprimer cette photo ?')"
                              class="position-absolute top-0 end-0">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm p-0 px-1" style="font-size: .7rem;">✕</button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            @endif
        @endauth

        {{-- Shop name & details --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="badge badge-category mb-2">{{ $shop->category->name }}</span>
                        <h2 class="fw-bold">{{ $shop->name }}</h2>
                        <p class="text-muted mb-1">
                            <i class="bi bi-person"></i>
                            Vendeur : <strong>{{ $shop->vendor->user->name }}</strong>
                        </p>
                        @if($shop->stall_number)
                        <p class="text-muted mb-1">
                            <i class="bi bi-geo-alt"></i> Stand n° {{ $shop->stall_number }}
                        </p>
                        @endif
                        @if($shop->phone)
                        <p class="text-muted mb-1">
                            <i class="bi bi-telephone"></i>
                            <a href="tel:{{ $shop->phone }}">{{ $shop->phone }}</a>
                        </p>
                        @endif
                    </div>
                    @if($shop->average_rating)
                    <div class="text-center">
                        <div style="font-size: 2rem; font-weight: 700; color: #e07b39;">
                            ⭐ {{ $shop->average_rating }}
                        </div>
                        <small class="text-muted">{{ $shop->reviews->count() }} avis</small>
                    </div>
                    @endif
                </div>

                @if($shop->description)
                <hr>
                <p class="mb-0">{{ $shop->description }}</p>
                @endif
            </div>
        </div>

        {{-- Reviews --}}
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-3"><i class="bi bi-star"></i> Avis clients</h5>

                @if($shop->reviews->isEmpty())
                    <p class="text-muted">Aucun avis pour le moment.</p>
                @else
                    @foreach($shop->reviews as $review)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $review->user->name }}</strong>
                            <span class="text-warning">
                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= $review->rating ? '⭐' : '☆' }}
                                @endfor
                            </span>
                        </div>
                        @if($review->comment)
                            <p class="mb-0 text-muted mt-1">{{ $review->comment }}</p>
                        @endif
                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                    </div>
                    @endforeach
                @endif

                {{-- Add review form --}}
                @auth
                <hr>
                <h6>Laisser un avis</h6>
                <form method="POST" action="{{ route('reviews.store', $shop) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Note</label>
                        <select name="rating" class="form-select" required>
                            <option value="">Choisir une note</option>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }} ⭐</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Commentaire (optionnel)</label>
                        <textarea name="comment" class="form-control" rows="2"
                                  placeholder="Votre avis..."></textarea>
                    </div>
                    <button class="btn btn-souk">Envoyer l'avis</button>
                </form>
                @else
                <p class="text-muted mt-2">
                    <a href="{{ route('login') }}">Connectez-vous</a> pour laisser un avis.
                </p>
                @endauth
            </div>
        </div>
    </div>

    {{-- Right: sidebar --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold">Actions</h6>
                @auth
                    @if(Auth::user()->isAdmin() || (Auth::user()->vendor && Auth::user()->vendor->id === $shop->vendor_id))
                    <a href="{{ route('shops.edit', $shop) }}" class="btn btn-outline-secondary w-100 mb-2">
                        <i class="bi bi-pencil"></i> Modifier la boutique
                    </a>
                    <form method="POST" action="{{ route('shops.destroy', $shop) }}"
                          onsubmit="return confirm('Supprimer cette boutique définitivement ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </form>
                    @endif
                @endauth
                <a href="{{ route('shops.index') }}" class="btn btn-souk w-100 mt-2">
                    <i class="bi bi-arrow-left"></i> Retour aux boutiques
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold">Statut</h6>
                <span class="badge {{ $shop->status === 'active' ? 'bg-success' : 'bg-secondary' }} fs-6">
                    {{ $shop->status === 'active' ? '✅ Active' : '⏸ Inactive' }}
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
