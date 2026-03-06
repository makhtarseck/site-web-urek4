<footer class="footer bg-dark text-white pt-5 pb-4">
    <div class="container">
        <div class="row">
            <!-- Colonne 1: À propos -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-about">
                    <div class="d-flex align-items-center mb-3">
                        <div class="logo-circle bg-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                             style="width: 40px; height: 40px;">
                            <span class="text-primary fw-bold">U</span>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">UREK</h5>
                            <small>Amicale des Étudiants Kaolackois</small>
                        </div>
                    </div>
                    <p class="text-light mb-4" style="opacity: 0.8;">
                        Une communauté d'entraide et de solidarité pour les étudiants 
                        kaolackois à Dakar et dans toute la région.
                    </p>
                    <div class="social-icons">
                        <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <!-- Colonne 2: Liens rapides -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="fw-bold mb-4">Liens Rapides</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}" class="text-light footer-link">Accueil</a></li>
                    <li class="mb-2"><a href="{{ route('bureau.index') }}" class="text-light footer-link">Le Bureau</a></li>
                    <li class="mb-2"><a href="{{ route('documents.index') }}" class="text-light footer-link">Bibliothèque</a></li>
                    <li class="mb-2"><a href="{{ route('housing.index') }}" class="text-light footer-link">Logement</a></li>
                    <li class="mb-2"><a href="{{ route('events.index') }}" class="text-light footer-link">Activités</a></li>
                </ul>
            </div>
            
            <!-- Colonne 3: Services -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fw-bold mb-4">Nos Services</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Soutien académique</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Aide au logement</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Orientation universitaire</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Événements culturels</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i> Solidarité étudiante</li>
                </ul>
            </div>
            
            <!-- Colonne 4: Contact -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fw-bold mb-4">Contactez-nous</h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <div class="d-flex">
                            <i class="fas fa-map-marker-alt text-primary me-3 mt-1"></i>
                            <span>Université Cheikh Anta Diop<br>UCAD 2, Dakar</span>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex">
                            <i class="fas fa-envelope text-primary me-3 mt-1"></i>
                            <span>contact@urek.sn</span>
                        </div>
                    </li>
                    <li class="mb-3">
                        <div class="d-flex">
                            <i class="fas fa-phone text-primary me-3 mt-1"></i>
                            <span>+221 77 123 45 67</span>
                        </div>
                    </li>
                    <li>
                        <div class="d-flex">
                            <i class="fas fa-clock text-primary me-3 mt-1"></i>
                            <span>Lun - Ven: 9h - 17h</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="row mt-4 pt-4 border-top border-secondary">
            <div class="col-md-12 text-center">
                <p class="mb-0" style="opacity: 0.7;">
                    &copy; {{ date('Y') }} UREK - Amicale Régionale des Étudiants Kaolackois. 
                    Tous droits réservés.
                </p>
            </div>
        </div>
    </div>
</footer>