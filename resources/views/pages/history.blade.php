@extends('layouts.app')

@section('title', 'Notre Histoire - UREK')

@section('content')
<div class="container py-5">
    <h1 class="mb-5 text-center">Notre Histoire</h1>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="timeline">
                <div class="card mb-4 border-left-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">2015 - Fondation de l'UREK</h5>
                        <p>L'Amicale Régionale des Étudiants Kaolackois (UREK) a été fondée par un groupe passionné d'étudiants kaolackois à l'Université Cheikh Anta Diop de Dakar. L'objectif principal était de créer un réseau d'entraide et de solidarité pour les étudiants originaires de Kaolack.</p>
                    </div>
                </div>

                <div class="card mb-4 border-left-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">2016-2017 - Premiers projets</h5>
                        <p>L'association organise les premières sorties, réunions et événements. Les premiers membres se mobilisent pour créer une communauté solidaire et festive.</p>
                    </div>
                </div>

                <div class="card mb-4 border-left-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">2018 - Première bibliothèque numérique</h5>
                        <p>Mise en place de la première version de notre plateforme de partage de documents académiques. Les étudiants commencent à partager des cours, TD, TP et supports de révision.</p>
                    </div>
                </div>

                <div class="card mb-4 border-left-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">2019 - Expansion des services</h5>
                        <p>Lancement de services additionnels : aide à la recherche de logement, organisation d'ateliers, sessions de mentorat entre étudiants.</p>
                    </div>
                </div>

                <div class="card mb-4 border-left-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">2021 - Nouvelle plateforme web</h5>
                        <p>Développement et mise en ligne de la plateforme web complète avec toutes les fonctionnalités actuelles : espace étudiant, gestion des demandes de logement, bibliothèque numérique avancée.</p>
                    </div>
                </div>

                <div class="card mb-4 border-left-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">2023 - Croissance et reconnaissance</h5>
                        <p>L'UREK atteint plusieurs milliers de membres. L'association est reconnue comme un acteur majeur de l'aide aux étudiants kaolackois.</p>
                    </div>
                </div>

                <div class="card border-left-primary">
                    <div class="card-body">
                        <h5 class="card-title text-primary">2026 - Présent et futur</h5>
                        <p>Aujourd'hui, l'UREK reste mobilisée sur sa mission d'entraide et prépare de nouveaux services pour améliorer l'expérience de ses membres. Rejoignez-nous dans cette belle aventure !</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.border-left-primary {
    border-left: 4px solid #2c5aa0 !important;
}
.timeline {
    position: relative;
}
</style>
@endsection