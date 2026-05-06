@extends('layouts.app')
@section('title', 'Accès Refusé')
@section('content')
<div class="text-center py-5">
    <div style="font-size: 5rem;">🚫</div>
    <h1 class="fw-bold text-danger mt-3">403 - Accès Refusé</h1>
    <p class="text-muted fs-5">{{ $exception->getMessage() ?? 'Vous n\'avez pas la permission d\'accéder à cette page.' }}</p>
    <a href="{{ route('home') }}" class="btn btn-souk mt-3">
        <i class="bi bi-house"></i> Retour à l'accueil
    </a>
</div>
@endsection
