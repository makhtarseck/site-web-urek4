@extends('layouts.app')

@section('title', 'À propos - UREK')

@section('content')
<section class="hero-section" style="background: linear-gradient(rgba(44, 90, 160, 0.9), rgba(44, 90, 160, 0.8)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; padding: 100px 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-4 fw-bold mb-4">À propos de l'UREK</h1>
                <p class="lead">Découvrez notre histoire, notre mission et nos valeurs</p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="h3 text-primary mb-4">Qui sommes-nous ?</h2>
                <p class="mb-3">L'Amicale Régionale des Étudiants Kaolackois (UREK) est une association d'étudiants originaires ou basés à Kaolack qui œuvre pour le bien-être, l'entraide et la réussite académique de ses membres.</p>
                <p class="mb-3">Fondée sur des principes de solidarité et de fraternité, l'UREK réunit des centaines d'étudiants autour d'objectifs communs : faciliter l'intégration, favoriser l'excellence académique et créer un véritable réseau de soutien.</p>

                <h2 class="h3 text-primary mt-5 mb-4">Notre Mission</h2>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Soutien académique :</strong> Partage de ressources, cours, TD et examens pour faciliter la réussite des étudiants</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Aide au logement :</strong> Faciliter l'accès au logement pour les étudiants en difficulté</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Entraide et solidarité :</strong> Créer un réseau d'entraide entre étudiants</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Événements :</strong> Organiser des événements culturels et sociaux</li>
                    <li class="mb-3"><i class="fas fa-check text-success me-2"></i> <strong>Représentation :</strong> Défendre les intérêts des étudiants kaolackois</li>
                </ul>

                <h2 class="h3 text-primary mt-5 mb-4">Nos Valeurs</h2>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-handshake text-primary me-2"></i> Solidarité</h5>
                                <p class="card-text">L'entraide entre étudiants est au cœur de notre action.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-graduation-cap text-primary me-2"></i> Excellence</h5>
                                <p class="card-text">Nous encourageons la réussite académique et personnelle.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-heart text-primary me-2"></i> Engagement</h5>
                                <p class="card-text">Nous nous investissons pleinement pour nos membres.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h5 class="card-title"><i class="fas fa-globe text-primary me-2"></i> Inclusivité</h5>
                                <p class="card-text">Nous accueillons tous les étudiants sans distinction.</p>
                            </div>
                        </div>
                    </div>
                </div>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-date bg-primary text-white p-3 rounded">
                            <h4 class="mb-0">Aujourd'hui</h4>
                        </div>
                        <div class="timeline-content p-4 bg-light rounded">
                            <h4>Plus de 150 membres actifs</h4>
                            <p>L'UREK compte aujourd'hui plus de 150 membres actifs et continue de grandir chaque année.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-light">
    <div class="container">
        <h2 class="section-title text-center mb-5">Nos Valeurs</h2>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-hands-helping fa-2x"></i>
                        </div>
                        <h4 class="card-title">Solidarité</h4>
                        <p class="card-text">Nous croyons en l'entraide et au soutien mutuel entre les membres de notre communauté.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-graduation-cap fa-2x"></i>
                        </div>
                        <h4 class="card-title">Excellence</h4>
                        <p class="card-text">Nous encourageons l'excellence académique et professionnelle chez tous nos membres.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h4 class="card-title">Communauté</h4>
                        <p class="card-text">Nous construisons une communauté soudée où chacun peut s'épanouir et progresser.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
    }
    
    .timeline-item {
        position: relative;
    }
    
    .timeline-date {
        position: absolute;
        left: -100px;
        top: 0;
        width: 80px;
        text-align: center;
    }
    
    .timeline-content {
        margin-left: 40px;
    }
    
    .icon-circle {
        transition: transform 0.3s ease;
    }
    
    .card:hover .icon-circle {
        transform: scale(1.1);
    }
    
    @media (max-width: 768px) {
        .timeline-date {
            position: relative;
            left: 0;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .timeline-content {
            margin-left: 0;
        }
    }
</style>
@endpush