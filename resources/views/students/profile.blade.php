@extends('layouts.app')

@section('title', 'Mon profil - UREK')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Mon profil</h1>

    <div class="card mb-4">
        <div class="card-body">
            <h4 class="card-title mb-3">Informations personnelles</h4>
            <p><strong>Nom / Prénom:</strong> {{ $user->name ?? 'Non renseigné' }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Rôle:</strong> {{ $user->role ?? 'Étudiant' }}</p>
        </div>
    </div>

    @unless($user->isAdmin())
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="card-title mb-3">Ma demande de logement</h4>
            @if($demande)
                <p><strong>Nom complet:</strong> {{ $demande->prenom }} {{ $demande->nom }}</p>
                <p><strong>Email:</strong> {{ $demande->email }}</p>
                <p><strong>Téléphone:</strong> {{ $demande->telephone }}</p>
                <p><strong>Commune:</strong> {{ $demande->commune }}</p>
                <p><strong>Niveau:</strong> {{ $demande->niveau }}</p>
                <p><strong>Déjà logé:</strong> {{ $demande->est_loge ? 'Oui' : 'Non' }}</p>
                <a href="{{ route('housing.edit', $demande->id) }}" class="btn btn-primary">Modifier ma demande</a>
            @else
                <p class="text-muted">Vous n'avez pas encore de demande de logement.</p>
                <a href="{{ route('housing.formulaire') }}" class="btn btn-success">Créer une demande</a>
            @endif
        </div>
    </div>
    @endunless
</div>
@endsection