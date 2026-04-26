@extends('layouts.app')

@section('title', 'Détails étudiant - ' . $student->name . ' - UREK')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>{{ $student->name }}</h1>
            <p class="text-muted">Étudiant</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Informations personnelles</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>Nom:</strong> {{ $student->name }}
                        </li>
                        <li class="mb-2">
                            <strong>Email:</strong> <a href="mailto:{{ $student->email }}">{{ $student->email }}</a>
                        </li>
                        <li class="mb-2">
                            <strong>Rôle:</strong> <span class="badge bg-info">{{ $student->role }}</span>
                        </li>
                        <li class="mb-2">
                            <strong>Date d'inscription:</strong> {{ $student->created_at->format('d/m/Y à H:i') }}
                        </li>
                        <li class="mb-2">
                            <strong>Dernière modification:</strong> {{ $student->updated_at->format('d/m/Y à H:i') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            @if($housingRequest)
            <div class="card shadow-sm mb-4 border-success">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-home"></i> Demande de logement</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>Statut:</strong> 
                            <span class="badge bg-{{ $housingRequest->status === 'approved' ? 'success' : ($housingRequest->status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ ucfirst($housingRequest->status) }}
                            </span>
                        </li>
                        <li class="mb-2">
                            <strong>Budget mensuel:</strong> {{ $housingRequest->budget_range ?? 'Non spécifié' }} DH
                        </li>
                        <li class="mb-2">
                            <strong>Préférence zone:</strong> {{ $housingRequest->preferred_area ?? 'Non spécifié' }}
                        </li>
                        <li class="mb-2">
                            <strong>Date de demande:</strong> {{ $housingRequest->created_at->format('d/m/Y à H:i') }}
                        </li>
                    </ul>
                </div>
            </div>
            @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Cet étudiant n'a pas soumis de demande de logement.
            </div>
            @endif
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-trash"></i> Zone de danger</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ? Cette action est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Supprimer cet étudiant
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
