<!-- Header Top Bar (comme clubtdsi.sn) -->
<div class="header-top bg-dark py-2 d-none d-md-block">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="text-white small">
                    <i class="fas fa-envelope me-2"></i> contact@urek.sn
                    <i class="fas fa-phone ms-4 me-2"></i> +221 77 123 45 67
                </div>
            </div>
            <div class="col-md-6 text-end">
                <div class="social-links">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Navigation principale -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('home') }}">
            <div class="d-flex align-items-center">
                <div class="logo-circle bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                     style="width: 40px; height: 40px;">
                    <span class="text-white fw-bold">U</span>
                </div>
                <div>
                    <span class="fw-bold fs-4 text-primary">UREK</span>
                    <small class="d-block text-muted" style="font-size: 0.7rem; margin-top: -5px;">
                        Amicale des Étudiants Kaolackois
                    </small>
                </div>
            </div>
        </a>
        
        <!-- Menu mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Menu items -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" 
                       href="{{ route('home') }}">
                        <i class="fas fa-home me-1"></i> Accueil
                    </a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('bureau*') ? 'active' : '' }}" 
                       href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-users me-1"></i> L'Association
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('about') }}">À propos</a></li>
                        <li><a class="dropdown-item" href="{{ route('bureau.index') }}">Le Bureau</a></li>
                        <li><a class="dropdown-item" href="{{ route('history') }}">Notre Histoire</a></li>
                        <li><a class="dropdown-item" href="{{ route('missions') }}">Nos Missions</a></li>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('documents*') ? 'active' : '' }}" 
                       href="{{ route('documents.index') }}">
                        <i class="fas fa-book me-1"></i> Bibliothèque
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('housing*') ? 'active' : '' }}" 
                       href="{{ route('housing.index') }}">
                        <i class="fas fa-home me-1"></i> Logement
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('events*') ? 'active' : '' }}" 
                       href="{{ route('events.index') }}">
                        <i class="fas fa-calendar-alt me-1"></i> Activités
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact*') ? 'active' : '' }}" 
                       href="{{ route('contact') }}">
                        <i class="fas fa-envelope me-1"></i> Contact
                    </a>
                </li>
                
                <!-- Guest actions -->
                @guest
                    <li class="nav-item ms-2">
                        <a href="{{ route('login', ['register' => 1]) }}" class="btn btn-primary">
                            <i class="fas fa-user-plus me-1"></i> S'inscrire
                        </a>
                    </li>
                @endguest

                <!-- Authenticated user menu -->
                @auth
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->isStudent())
                                <li><a class="dropdown-item" href="{{ route('students.profile') }}">Mon profil</a></li>
                            @endif
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Admin</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>