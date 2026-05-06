@extends('layouts.app')
@section('title', 'Ajouter une boutique')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-4">
                    <i class="bi bi-plus-circle" style="color: var(--souk-orange)"></i>
                    Ajouter une boutique
                </h3>

                {{-- Validation errors --}}
                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('shops.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3">
                        {{-- Name --}}
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nom de la boutique *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Ex: Boutique Hassan" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Catégorie *</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Choisir...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="4" placeholder="Décrivez votre boutique...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}" placeholder="Ex: 0661234567">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Stall number --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Numéro de stand</label>
                            <input type="text" name="stall_number" class="form-control @error('stall_number') is-invalid @enderror"
                                   value="{{ old('stall_number') }}" placeholder="Ex: A-12">
                            @error('stall_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Photos --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Photos</label>
                            <input type="file" name="photos[]" class="form-control @error('photos') is-invalid @enderror"
                                   multiple accept="image/*">
                            <small class="text-muted">Formats acceptés : JPG, PNG, WEBP. Max 2MB par photo.</small>
                            @error('photos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="col-12 d-flex gap-2 mt-2">
                            <button type="submit" class="btn btn-souk px-4">
                                <i class="bi bi-check-circle"></i> Créer la boutique
                            </button>
                            <a href="{{ route('shops.index') }}" class="btn btn-outline-secondary px-4">
                                Annuler
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Client-side JS validation (optional layer on top of server validation)
document.querySelector('form').addEventListener('submit', function(e) {
    let valid = true;
    const errors = [];

    const name = document.querySelector('[name="name"]').value.trim();
    const category = document.querySelector('[name="category_id"]').value;

    if (name.length < 3) {
        errors.push('Le nom doit contenir au moins 3 caractères.');
        valid = false;
    }
    if (!category) {
        errors.push('Veuillez sélectionner une catégorie.');
        valid = false;
    }

    const photos = document.querySelector('[name="photos[]"]').files;
    for (let i = 0; i < photos.length; i++) {
        if (photos[i].size > 2 * 1024 * 1024) {
            errors.push(`La photo "${photos[i].name}" dépasse 2MB.`);
            valid = false;
        }
    }

    if (!valid) {
        e.preventDefault();
        let alertDiv = document.getElementById('js-errors');
        if (!alertDiv) {
            alertDiv = document.createElement('div');
            alertDiv.id = 'js-errors';
            alertDiv.className = 'alert alert-warning mt-3';
            document.querySelector('form').prepend(alertDiv);
        }
        alertDiv.innerHTML = '<ul class="mb-0">' +
            errors.map(e => `<li>${e}</li>`).join('') + '</ul>';
        window.scrollTo(0, 0);
    }
});
</script>
@endpush
