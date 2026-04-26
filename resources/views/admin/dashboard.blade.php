@extends('layouts.app')

@section('title', 'Dashboard Administrateur - UREK')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-0">
                <i class="fas fa-tachometer-alt"></i> Dashboard Administrateur
            </h1>
            <p class="text-muted mt-2">Bienvenue, {{ auth()->user()->name }} !</p>
        </div>
        <div class="col-md-4 text-end">
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </button>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">{{ \App\Models\User::where('role', 'student')->count() }}</h5>
                            <p class="card-text mb-0">Étudiants inscrits</p>
                        </div>
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">{{ \App\Models\Document::count() }}</h5>
                            <p class="card-text mb-0">Documents</p>
                        </div>
                        <i class="fas fa-file fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">{{ \App\Models\DemandeLogement::count() }}</h5>
                            <p class="card-text mb-0">Demandes logement</p>
                        </div>
                        <i class="fas fa-home fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title mb-0">{{ \App\Models\Document::sum('download_count') }}</h5>
                            <p class="card-text mb-0">Téléchargements</p>
                        </div>
                        <i class="fas fa-download fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Actions rapides</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.documents.create') }}" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i><br>
                                <small>Ajouter un document</small>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.students.index') }}" class="btn btn-info w-100">
                                <i class="fas fa-users"></i><br>
                                <small>Gérer les étudiants</small>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.housing.requests') }}" class="btn btn-success w-100">
                                <i class="fas fa-home"></i><br>
                                <small>Demandes logement</small>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary w-100">
                                <i class="fas fa-file"></i><br>
                                <small>Gérer documents</small>
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('admin.bureau.index') }}" class="btn btn-dark w-100">
                                <i class="fas fa-users-cog"></i><br>
                                <small>Gérer le bureau</small>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activité récente -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-clock"></i> Étudiants récents</h5>
                </div>
                <div class="card-body">
                    @php
                        $recentStudents = \App\Models\User::where('role', 'student')
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp

                    @if($recentStudents->isEmpty())
                        <p class="text-muted mb-0">Aucun étudiant récent.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($recentStudents as $student)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $student->name }}
                                <small class="text-muted">{{ $student->created_at->diffForHumans() }}</small>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-file"></i> Documents populaires</h5>
                </div>
                <div class="card-body">
                    @php
                        $popularDocs = \App\Models\Document::orderBy('download_count', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp

                    @if($popularDocs->isEmpty())
                        <p class="text-muted mb-0">Aucun document.</p>
                    @else
                        <ul class="list-group list-group-flush">
                            @foreach($popularDocs as $doc)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ Str::limit($doc->name, 30) }}
                                <span class="badge bg-primary">{{ $doc->download_count }}</span>
                            </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
