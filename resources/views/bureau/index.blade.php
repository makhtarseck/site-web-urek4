@extends('layouts.app')

@section('title', 'Le Bureau - UREK')

@section('content')
<div class="container py-5">
    <!-- En-tête -->
    <div class="row mb-5">
        <div class="col-md-12">
            <h1 class="mb-2">Le Bureau UREK</h1>
            <p class="text-muted lead">Rencontrez les membres de notre bureau qui travaillent pour le bien-être des étudiants kaolackois</p>
        </div>
    </div>

    @if($members->isEmpty())
        <div class="alert alert-info text-center py-5">
            <i class="fas fa-info-circle fa-2x mb-3"></i>
            <p>Aucun membre du bureau n'a été défini pour le moment.</p>
        </div>
    @else
        <!-- Grouper par position si présent -->
        @foreach($groupedMembers as $position => $positionMembers)
            <div class="mb-5">
                <h2 class="text-primary border-bottom pb-3 mb-4">{{ $position }}</h2>
                <!-- horizontal scrollable flex container -->
                <div class="horizontal-scroll g-4">
                    @foreach($positionMembers as $member)
                        <div class="flex-shrink-0" style="min-width: 250px;">
                            <div class="card h-100 shadow-sm border-0 transition-all hover-lift">
                                <!-- Photo -->
                                @if($member->photo)
                                    <img src="{{ asset('storage/' . $member->photo) }}" 
                                         alt="{{ $member->name }}" 
                                         class="card-img-top" 
                                         style="height: 250px; object-fit: cover;">
                                @else
                                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" 
                                         style="height: 250px;">
                                        <i class="fas fa-user-circle fa-5x text-white opacity-50"></i>
                                    </div>
                                @endif

                                <div class="card-body text-center">
                                    <h5 class="card-title mb-1">{{ $member->name }}</h5>
                                    <p class="card-text">
                                        <span class="badge bg-primary">{{ $member->position }}</span>
                                    </p>

                                    @if($member->faculty)
                                        <p class="small text-muted mb-2">
                                            <i class="fas fa-graduation-cap"></i> {{ $member->faculty }}
                                        </p>
                                    @endif
                                    @if($member->level)
                                        <p class="small text-muted mb-2">
                                            <i class="fas fa-layer-group"></i> {{ $member->level }}
                                        </p>
                                    @endif
                                    @if($member->commune)
                                        <p class="small text-muted mb-2">
                                            <i class="fas fa-map-marker-alt"></i> {{ $member->commune }}
                                        </p>
                                    @endif

                                    @if($member->description)
                                        <p class="small mb-3">{{ Str::limit($member->description, 100) }}</p>
                                    @endif

                                    <!-- Contact info -->
                                    <div class="contact-info small">
                                        @if($member->email)
                                            <p class="mb-1">
                                                <a href="mailto:{{ $member->email }}" class="text-decoration-none">
                                                    <i class="fas fa-envelope text-danger"></i> {{ $member->email }}
                                                </a>
                                            </p>
                                        @endif
                                        @if($member->phone)
                                            <p class="mb-0">
                                                <a href="tel:{{ $member->phone }}" class="text-decoration-none">
                                                    <i class="fas fa-phone text-success"></i> {{ $member->phone }}
                                                </a>
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                @if($member->description)
                                    <div class="card-footer bg-light">
                                        <a href="{{ route('bureau.show', $member->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                            En savoir plus <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    @endif

    <!-- CTA Contact -->
    <div class="row mt-5 pt-5 border-top">
        <div class="col-md-12">
            <div class="card bg-light border-0">
                <div class="card-body text-center py-5">
                    <h3 class="mb-3">Vous avez une question ?</h3>
                    <p class="lead text-muted mb-4">Contactez-nous directement ou envoyez-nous un message.</p>
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane me-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-lift {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
}

.card-img-top {
    transition: transform 0.3s ease;
}

.hover-lift:hover .card-img-top {
    transform: scale(1.05);
}

/* Horizontal scrolling container for small devices */
.horizontal-scroll {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    padding-bottom: 1rem;
}
.horizontal-scroll > .flex-shrink-0 {
    margin-right: 1rem;
}
</style>
@endsection
