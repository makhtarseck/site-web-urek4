@extends('layouts.app')

@section('title', $member->name . ' - UREK')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Photo et info principales -->
        <div class="col-md-4 mb-4 mb-md-0">
            @if($member->photo)
                <img src="{{ asset('storage/' . $member->photo) }}" 
                     alt="{{ $member->name }}" 
                     class="img-fluid rounded shadow mb-4"
                     style="width: 100%; object-fit: cover; height: 400px;">
            @else
                <div class="bg-secondary rounded d-flex align-items-center justify-content-center mb-4" 
                     style="width: 100%; height: 400px;">
                    <i class="fas fa-user-circle fa-10x text-white opacity-50"></i>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informations</h5>
                </div>
                <div class="card-body">
                    <p class="mb-3">
                        <strong>Poste :</strong><br>
                        <span class="badge bg-primary fs-6">{{ $member->position }}</span>
                    </p>

                    @if($member->faculty)
                        <p class="mb-3">
                            <strong><i class="fas fa-graduation-cap me-2"></i>Faculté :</strong><br>
                            {{ $member->faculty }}
                        </p>
                    @endif
                    @if($member->level)
                        <p class="mb-3">
                            <strong><i class="fas fa-layer-group me-2"></i>Niveau :</strong><br>
                            {{ $member->level }}
                        </p>
                    @endif
                    @if($member->commune)
                        <p class="mb-3">
                            <strong><i class="fas fa-map-marker-alt me-2"></i>Commune :</strong><br>
                            {{ $member->commune }}
                        </p>
                    @endif

                    @if($member->email)
                        <p class="mb-3">
                            <strong><i class="fas fa-envelope me-2 text-danger"></i>Email :</strong><br>
                            <a href="mailto:{{ $member->email }}" class="text-decoration-none">{{ $member->email }}</a>
                        </p>
                    @endif

                    @if($member->phone)
                        <p class="mb-0">
                            <strong><i class="fas fa-phone me-2 text-success"></i>Téléphone :</strong><br>
                            <a href="tel:{{ $member->phone }}" class="text-decoration-none">{{ $member->phone }}</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description et contenu -->
        <div class="col-md-8">
            <div class="mb-4">
                <h1 class="mb-2">{{ $member->name }}</h1>
                <p class="text-muted">
                    <i class="fas fa-briefcase me-2"></i>{{ $member->position }}
                </p>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">À propos</h5>
                </div>
                <div class="card-body">
                    @if($member->description)
                        <p class="lead">{{ $member->description }}</p>
                    @else
                        <p class="text-muted">Aucune description disponible.</p>
                    @endif
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="d-flex gap-2 flex-wrap mb-4">
                @if($member->email)
                    <a href="mailto:{{ $member->email }}" class="btn btn-primary">
                        <i class="fas fa-envelope me-2"></i>Envoyer un email
                    </a>
                @endif

                @if($member->phone)
                    <a href="tel:{{ $member->phone }}" class="btn btn-success">
                        <i class="fas fa-phone me-2"></i>Appeler
                    </a>
                @endif

                <a href="{{ route('bureau.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour au bureau
                </a>
            </div>
        </div>
    </div>

    <!-- Autres membres du bureau -->
    <div class="row mt-5 pt-5 border-top">
        <div class="col-md-12">
            <h3 class="mb-4">Autres membres du bureau</h3>
            <div class="row g-3">
                @php
                    $otherMembers = \App\Models\BureauMember::where('is_active', true)
                        ->where('id', '!=', $member->id)
                        ->limit(4)
                        ->get();
                @endphp

                @forelse($otherMembers as $other)
                    <div class="col-md-3">
                        <div class="card h-100 shadow-sm text-center">
                            @if($other->photo)
                                <img src="{{ asset('storage/' . $other->photo) }}" 
                                     alt="{{ $other->name }}" 
                                     class="card-img-top" 
                                     style="height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center" 
                                     style="height: 150px;">
                                    <i class="fas fa-user-circle fa-3x text-white opacity-50"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                <h6 class="card-title">{{ $other->name }}</h6>
                                <p class="small text-muted mb-2">{{ $other->position }}</p>
                                <a href="{{ route('bureau.show', $other->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                    Voir profil
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Aucun autre membre disponible.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
