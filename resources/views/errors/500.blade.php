@extends('layouts.app')
@section('title', 'Erreur Serveur')
@section('content')
<div class="text-center py-5">
    <div style="font-size: 5rem;">⚠️</div>
    <h1 class="fw-bold text-danger mt-3">500 - Erreur Serveur</h1>
    <p class="text-muted fs-5">Une erreur interne est survenue. Veuillez réessayer plus tard.</p>
    <a href="{{ route('home') }}" class="btn btn-souk mt-3">
        <i class="bi bi-house"></i> Retour à l'accueil
    </a>
</div>
@endsection
