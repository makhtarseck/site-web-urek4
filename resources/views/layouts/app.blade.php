<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UREK')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('urek.jpeg') }}">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- CSS Personnalisé -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- CSS temporaire inline -->
    <style>
        /* CSS temporaire pour commencer */
        :root {
            --primary-blue: #2c5aa0;
            --secondary-red: #e63946;
        }
        body {
            font-family: 'Open Sans', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            color: var(--primary-blue);
        }
        .bg-primary {
            background-color: var(--primary-blue) !important;
        }
        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }
        .navbar-brand {
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        .urek-logo {
            height: 45px;
            width: auto;
            margin-right: 10px;
        }
        
        /* Footer amélioré */
        .footer-cta {
            background: linear-gradient(135deg, var(--primary-blue) 0%, #1e3a8a 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 0;
        }
        .footer-cta h2 {
            color: white !important;
            font-size: 2.2rem;
            margin-bottom: 20px;
        }
        .footer-cta h2::after {
            display: none;
        }
        .footer-cta p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 30px;
        }
        .footer-main {
            background-color: #1a365d;
            color: white;
            padding: 60px 0 30px;
        }
        .footer-copyright {
            background-color: #0f2547;
            padding: 20px 0;
            text-align: center;
        }
        .service-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 25px;
            height: 100%;
            transition: transform 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .service-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }
        .service-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: white;
        }
        .quick-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        .quick-links a:hover {
            color: white;
            transform: translateX(5px);
        }
        .contact-info p {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .contact-info i {
            margin-right: 10px;
            color: var(--primary-blue);
        }
    </style>
</head>
<body>
    @if (!request()->routeIs('login') && !request()->routeIs('register'))
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.jpg') }}" alt="UREK Logo" class="urek-logo">
                <span class="text-primary fw-bold fs-4">UREK</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bureau.index') }}">Le Bureau</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                    </li>
                    @auth
                        <!-- Utilisateur connecté -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="{{ route('students.profile') }}">
                                    <i class="fas fa-user me-2"></i> Mon profil
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('documents.index') }}">
                                    <i class="fas fa-book me-2"></i> Bibliothèque
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('housing.index') }}">
                                    <i class="fas fa-home me-2"></i> Logement
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <!-- Utilisateur non connecté -->
                        <li class="nav-item">
                            <a class="btn btn-primary ms-2" href="{{ route('login') }}">S'inscrire</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    @endif

    <!-- Contenu principal -->
    <main>
        @yield('content')
    </main>

    <!-- Footer CTA (Call to Action) -->
    <!-- <section class="footer-cta">
        <div class="container text-center">
            <h2 class="fw-bold">Rejoignez notre communauté</h2>
            <p class="mb-4">Inscrivez-vous dès maintenant pour bénéficier de tous nos services et faire partie de notre réseau solidaire.</p>
            <a href="{{ route('students.create') }}" class="btn btn-light btn-lg px-5 py-3 fw-bold">
                S'inscrire maintenant <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </section> -->

    @if (!request()->routeIs('login') && !request()->routeIs('register'))
    <!-- Footer Services -->
    <section class="footer-main">
        <div class="container">
            <div class="row g-4 mb-5">
                <!-- <div class="col-md-4">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4 class="text-white">Bibliothèque Numérique</h4>
                        <p class="text-light">Accès à des centaines de documents académiques : cours, TD, TP, examens, mémoires.</p>
                        <a href="#" class="btn btn-outline-light mt-3">Explorer</a>
                    </div>
                </div> -->
                <!-- <div class="col-md-4">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto">
                            <i class="fas fa-home"></i>
                        </div>
                        <h4 class="text-white">Plateforme Logement</h4>
                        <p class="text-light">Trouvez facilement un logement adapté à vos besoins et votre budget à Dakar.</p>
                        <a href="#" class="btn btn-outline-light mt-3">Chercher</a>
                    </div>
                </div> -->
                <!-- <div class="col-md-4">
                    <div class="service-card text-center">
                        <div class="service-icon mx-auto">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4 class="text-white">Communauté & Réseau</h4>
                        <p class="text-light">Rejoignez une communauté solidaire et bénéficiez d'un réseau d'entraide étudiant.</p>
                        <a href="#" class="btn btn-outline-light mt-3">Rejoindre</a>
                    </div>
                </div> -->
            </div>

            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('images/logo.jpg') }}" alt="UREK Logo" class="urek-logo" style="height: 50px;">
                        <h4 class="mb-0 ms-3 text-white">UREK</h4>
                    </div>
                    <p class="text-light">Amicale Régionale des Étudiants Kaolackois - Une communauté solidaire pour la réussite académique et sociale.</p>
                    <div class="social-icons mt-4">
                        <a href="https://www.facebook.com/share/1XEuwo7jvh/?mibextid=wwXIfr" class="text-white me-3 fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white me-3 fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/urek4717?igsh=anFrY3RpcWpqdmtw&utm_source=qr" class="text-white me-3 fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="https://whatsapp.com/channel/0029VbCDU6G0lwgigJVSff2n" class="text-white me-3 fs-5"><i class="fab fa-whatsapp"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-linkedin"></i></a>
                        
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-4">Liens Rapides</h5>
                    <div class="quick-links">
                        <a href="{{ route('home') }}">Accueil</a>
                        <a href="{{ route('bureau.index') }}">Le Bureau</a>
                        <a href="{{ route('contact') }}">Contact</a>
                        <a href="{{ route('students.create') }}">Inscription</a>
                        <a href="#">Bibliothèque</a>
                        <a href="#">Logements</a>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-4">Contactez-nous</h5>
                    <div class="contact-info">
                        <p><i class="fas fa-envelope"></i> contact@urek.sn</p>
                        <p><i class="fas fa-phone"></i> +221 77 800 00 00</p>
                        <p><i class="fas fa-map-marker-alt"></i> Dakar, Sénégal</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    <!-- Copyright (always visible) -->
    <section class="footer-copyright">
        <div class="container">
            <p class="mb-0 text-light">&copy; {{ date('Y') }} UREK - Amicale Régionale des Étudiants Kaolackois. Tous droits réservés.</p>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Scripts personnalisés -->
    @stack('scripts')
</body>
</html>