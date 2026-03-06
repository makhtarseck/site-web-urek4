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
                    
                    <div class="mt-4">
                        <a href="{{ route('housing.edit', $demande->id) }}" class="btn btn-outline-primary me-2">
                            <i class="fas fa-edit me-2"></i>Modifier mes informations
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