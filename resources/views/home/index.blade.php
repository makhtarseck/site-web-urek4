@extends('layouts.app')

@section('title', 'Accueil - UREK')

@section('content')
    <!-- Hero Section (comme clubtdsi.sn) -->
    @guest
        <!-- simple hero for guests already shown above -->
    @endguest
    <section class="hero-section py-5" style="background: linear-gradient(rgba(44, 90, 160, 0.9), rgba(44, 90, 160, 0.8)); color: white;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">UREK</h1>
                    <h2 class="h2 mb-4">Amicale Régionale des Étudiants Kaolackois</h2>
                    <p class="lead mb-5">Une communauté d'entraide, de solidarité et d'excellence pour les étudiants kaolackois à Dakar et dans toute la région.</p>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        @guest
                            <a href="{{ route('login', ['register' => 1]) }}" class="btn btn-light btn-lg px-4">
                                <i class="fas fa-user-plus me-2"></i>S'inscrire
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </a>
                        @endguest

                        @auth
                            <a href="{{ route('students.profile') }}" class="btn btn-success btn-lg px-4">
                                <i class="fas fa-user me-2"></i>Mon profil
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-lg px-4">
                                    <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    @auth
    <!-- Statistiques -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <div class="display-6 fw-bold text-primary">{{ $stats['members'] ?? 0 }}</div>
                    <p class="text-muted">Membres du Bureau</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="display-6 fw-bold text-primary">{{ $stats['students'] ?? 0 }}</div>
                    <p class="text-muted">Étudiants Inscrits</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="display-6 fw-bold text-primary">{{ $stats['documents'] ?? 0 }}</div>
                    <p class="text-muted">Documents Partagés</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="display-6 fw-bold text-primary">{{ $stats['events'] ?? 0 }}</div>
                    <p class="text-muted">Événements à Venir</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="display-6 fw-bold text-primary">{{ $stats['housing_requests'] ?? 0 }}</div>
                    <p class="text-muted">Demandes de logement</p>
                </div>
            </div>
        </div>
    </section>

    <!-- À propos -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4">À propos de l'UREK</h2>
                    <p class="lead mb-4">L'Amicale Régionale des Étudiants Kaolackois (UREK) est une association estudiantine qui œuvre pour le bien-être et la réussite des étudiants originaires de Kaolack.</p>
                    
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Soutien académique et partage de ressources</li>
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Aide à la recherche de logement</li>
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Organisation d'événements culturels et sociaux</li>
                        <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Plateforme d'entraide et de solidarité</li>
                    </ul>
                    
                    <a href="{{ route('about') }}" class="btn btn-primary mt-3">En savoir plus</a>
                </div>
                
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                         alt="Étudiants UREK" 
                         class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Services -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Nos Services</h2>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 70px; height: 70px;">
                                <i class="fas fa-book fa-2x"></i>
                            </div>
                            <h4 class="card-title">Bibliothèque Numérique</h4>
                            <p class="card-text">Accès à des centaines de documents académiques : cours, TD, TP, examens, mémoires.</p>
                            <a href="{{ route('documents.index') }}" class="btn btn-outline-primary">Explorer</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 70px; height: 70px;">
                                <i class="fas fa-home fa-2x"></i>
                            </div>
                            <h4 class="card-title">Plateforme Logement</h4>
                            <p class="card-text">Trouvez facilement de logement .</p>
                            <!-- <a href="{{ route('housing.index') }}" class="btn btn-outline-primary">Chercher</a> -->
                             <!-- Dans la carte logement, changez le lien : -->
                            <a href="{{ route('housing.formulaire') }}" class="btn btn-outline-primary">
                                 <i class="fas fa-search me-2"></i>Postuler 
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                 style="width: 70px; height: 70px;">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <h4 class="card-title">Communauté & Réseau</h4>
                            <p class="card-text">Rejoignez une communauté solidaire et bénéficiez d'un réseau d'entraide étudiant.</p>
                            <a href="{{ route('students.create') }}" class="btn btn-outline-primary">Rejoindre</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Inscription -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h2 class="text-white mb-3">Rejoignez notre communauté</h2>
                    <p class="mb-0">Inscrivez-vous dès maintenant pour bénéficier de tous nos services et faire partie de notre réseau solidaire.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    @guest
                        <a href="{{ route('login', ['register' => 1]) }}" class="btn btn-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i> S'inscrire maintenant
                        </a>
                    @endguest

                    @auth
                        <a href="{{ route('students.profile') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-user me-2"></i> Voir mon profil
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endauth
@endsection

@push('styles')
<style>
    .hero-section {
        background-size: cover;
        background-position: center;
        min-height: 80vh;
        display: flex;
        align-items: center;
    }
    
    .icon-circle {
        transition: transform 0.3s ease;
    }
    
    .card:hover .icon-circle {
        transform: scale(1.1);
    }
    
    .card {
        transition: transform 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-10px);
    }
</style>
@endpush

@push('scripts')
<script>
    // Simple animation for counters
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.display-6');
        
        counters.forEach(counter => {
            const target = parseInt(counter.textContent);
            let current = 0;
            const increment = target / 50; // 50 steps
            
            const updateCounter = () => {
                if (current < target) {
                    current += increment;
                    counter.textContent = Math.floor(current);
                    setTimeout(updateCounter, 30);
                } else {
                    counter.textContent = target;
                }
            };
            
            // Start when visible
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCounter();
                        observer.unobserve(entry.target);
                    }
                });
            });
            
            observer.observe(counter);
        });
    });
</script>
@endpush