@extends('layouts.app')

@section('title', 'Merci - UREK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px;">
                            <i class="fas fa-check fa-3x"></i>
                        </div>
                    </div>
                    
                    <h2 class="mb-3">Merci {{ $demande->prenom }} !</h2>
                    <p class="lead mb-4">Votre demande de logement a été enregistrée avec succès.</p>
                    
                    <div class="alert alert-info text-start">
                        <h5 class="alert-heading">
                            <i class="fas fa-info-circle me-2"></i>Prochaines étapes :
                        </h5>
                        <ul class="mb-0">
                            <li>Un membre de l'UREK vous contactera </li>
                            <li>Nous analyserons votre situation et vos besoins</li>
                            <li>Vous recevrez des propositions adaptées</li>
                        </ul>
                    </div>
                    
                    <div class="card bg-light border-0 rounded-3 mt-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Détails de votre demande</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Nom complet :</div>
                                <div class="col-sm-8">{{ $demande->nom }} {{ $demande->prenom }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Email :</div>
                                <div class="col-sm-8">{{ $demande->email }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Téléphone :</div>
                                <div class="col-sm-8">{{ $demande->telephone }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Commune :</div>
                                <div class="col-sm-8">{{ $demande->commune }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Niveau :</div>
                                <div class="col-sm-8">{{ $demande->niveau }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Faculté :</div>
                                <div class="col-sm-8">{{ $demande->faculte }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Département :</div>
                                <div class="col-sm-8">{{ $demande->departement }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Famille à Dakar :</div>
                                <div class="col-sm-8">{{ $demande->famille_dakar ? 'Oui' : 'Non' }}</div>
                            </div>
                            @if($demande->famille_dakar)
                                <div class="row mb-2">
                                    <div class="col-sm-4 text-end text-muted">Lieu famille :</div>
                                    <div class="col-sm-8">{{ $demande->lieu_famille ?? '-' }}</div>
                                </div>
                            @endif
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Déjà logé :</div>
                                <div class="col-sm-8">{{ $demande->est_loge ? 'Oui' : 'Non' }}</div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-sm-4 text-end text-muted">Commentaire :</div>
                                <div class="col-sm-8">{{ $demande->commentaire ?: '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('housing.edit', $demande->id) }}" class="btn btn-outline-primary me-2">
                            <i class="fas fa-edit me-2"></i>Modifier ma demande
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>Retour à l'accueil
                        </a>
                    </div>

                    <p class="text-muted mt-4">
                        <small>
                            <i class="fas fa-lock me-1"></i>
                            Vos informations sont confidentielles et protégées
                        </small>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection