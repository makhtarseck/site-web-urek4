@extends('layouts.app')

@section('title', 'Nos Missions - UREK')

@section('content')
<div class="container py-5">
    <h1 class="mb-5 text-center">Nos Missions</h1>

    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="row g-4">
                <!-- Mission 1 -->
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-graduation-cap fa-2x"></i>
                            </div>
                            <h5 class="card-title text-primary">Soutien Académique</h5>
                            <p class="card-text">Nous mettons à disposition une bibliothèque numérique riche avec des cours, TD, TP et examens corrigés pour faciliter la réussite académique de nos membres.</p>
                        </div>
                    </div>
                </div>

                <!-- Mission 2 -->
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-home fa-2x"></i>
                            </div>
                            <h5 class="card-title text-primary">Aide au Logement</h5>
                            <p class="card-text">Nous aidons nos étudiants dans leur recherche de logement à Dakar à travers une plateforme dédiée et des annonces de ceux qui peuvent les accueillir.</p>
                        </div>
                    </div>
                </div>

                <!-- Mission 3 -->
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-handshake fa-2x"></i>
                            </div>
                            <h5 class="card-title text-primary">Entraide & Solidarité</h5>
                            <p class="card-text">Nous créons un réseau d'entraide entre étudiants pour que chacun puisse trouver du soutien moral, matériel et académique.</p>
                        </div>
                    </div>
                </div>

                <!-- Mission 4 -->
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-calendar-alt fa-2x"></i>
                            </div>
                            <h5 class="card-title text-primary">Événements Culturels</h5>
                            <p class="card-text">Nous organisons des événements sociaux, culturels et sportifs pour renforcer les liens entre nos membres et favoriser le bien-être.</p>
                        </div>
                    </div>
                </div>

                <!-- Mission 5 -->
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <h5 class="card-title text-primary">Mentorat & Conseils</h5>
                            <p class="card-text">Nos membres plus expérimentés partagent leurs conseils et expériences pour aider les nouveaux étudiants à mieux s'intégrer.</p>
                        </div>
                    </div>
                </div>

                <!-- Mission 6 -->
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-circle bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                <i class="fas fa-megaphone fa-2x"></i>
                            </div>
                            <h5 class="card-title text-primary">Représentation</h5>
                            <p class="card-text">Nous défendons les intérêts des étudiants kaolackois auprès des institutions académiques et gouvernementales.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 p-4 bg-light rounded">
                <h4 class="text-primary mb-3">Notre Engagement</h4>
                <p>Toutes nos missions sont guidées par nos valeurs fondamentales : <strong>solidarité, excellence, engagement et inclusivité</strong>. Nous croyons que la réussite de chaque étudiant contribue à la réussite collective et que l'entraide est la clé du succès.</p>
            </div>
        </div>
    </div>
</div>

<style>
.icon-circle {
    transition: transform 0.3s ease;
}
.card:hover .icon-circle {
    transform: scale(1.1);
}
</style>
@endsection