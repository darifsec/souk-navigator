@extends('layouts.app')
@section('title', 'Page Introuvable')
@section('content')
<div class="text-center py-5">
    <div style="font-size: 5rem;">🔍</div>
    <h1 class="fw-bold text-warning mt-3">404 - Page Introuvable</h1>
    <p class="text-muted fs-5">La page que vous cherchez n'existe pas ou a été déplacée.</p>
    <a href="{{ route('home') }}" class="btn btn-souk mt-3">
        <i class="bi bi-house"></i> Retour à l'accueil
    </a>
</div>
@endsection
