@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Plateforme de logement</h1>
    <p>Bienvenue sur la page d’accueil du logement.</p>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if($demande)
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Ma demande de logement</h5>
                <a href="{{ route('housing.edit', $demande->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-edit me-1"></i>Modifier
                </a>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Nom complet :</div>
                    <div class="col-sm-8">{{ $demande->prenom }} {{ $demande->nom }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Email :</div>
                    <div class="col-sm-8">{{ $demande->email }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Téléphone :</div>
                    <div class="col-sm-8">{{ $demande->telephone }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Commune :</div>
                    <div class="col-sm-8">{{ $demande->commune }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Niveau :</div>
                    <div class="col-sm-8">{{ $demande->niveau }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Est logé :</div>
                    <div class="col-sm-8">{{ $demande->est_loge ? 'Oui' : 'Non' }}</div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info mt-4">
            Vous n'avez pas encore de demande de logement. <a href="{{ route('housing.formulaire') }}" class="fw-bold">Déposer une demande</a>.
        </div>
    @endif
</div>
@endsection
