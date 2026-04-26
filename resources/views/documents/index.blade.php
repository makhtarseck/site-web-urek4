@extends('layouts.app')

@section('title', 'Documents - UREK')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-0">Bibliothèque de Documents</h1>
        </div>
        @if(auth()->check() && auth()->user()->isAdmin())
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un document
            </a>
        </div>
        @endif
    </div>

    {{-- filtre faculté / année / matière --}}
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-3">
            <select name="faculty" class="form-select">
                <option value="">Toutes les facultés</option>
                @foreach($faculties as $fac)
                    <option value="{{ $fac }}" {{ request('faculty')==$fac ? 'selected' : '' }}>{{ $fac }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="year" class="form-select">
                <option value="">Toutes les années</option>
                @foreach($years as $yr)
                    <option value="{{ $yr }}" {{ request('year')==$yr ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <input type="text" name="subject" class="form-control" placeholder="Recherche par matière" value="{{ request('subject') }}">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
    </form>

    @if($documents->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Aucun document disponible pour le moment.
        </div>
    @else
        @foreach($documents->groupBy('faculty') as $faculty => $facultyDocs)
            <div class="mb-3">
                <h2 class="h4">Faculté : {{ $faculty }}</h2>
            </div>
            <div class="row">
                @foreach($facultyDocs as $document)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $document->title }}</h5>
                        <p class="card-text text-muted small">{{ $document->description }}</p>
                        <p class="mb-1">
                            <small><strong>Faculté:</strong> {{ $document->faculty }}</small><br>
                            <small><strong>Année:</strong> {{ $document->year }}</small> &mdash;
                            <small><strong>Matière:</strong> {{ $document->subject }}</small>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-secondary">
                                <i class="fas fa-download"></i> {{ $document->download_count }} téléchargement(s)
                            </small>
                            <small class="text-secondary">{{ $document->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top">
                        <div class="d-flex gap-2">
                            <a href="{{ route('documents.show', $document->id) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                                <i class="fas fa-eye"></i> Voir
                            </a>
                            @if(auth()->check())
                            <a href="{{ route('documents.download', $document->id) }}" class="btn btn-sm btn-primary flex-grow-1">
                                <i class="fas fa-download"></i> Télécharger
                            </a>
                            @endif
                            @if(auth()->check() && auth()->user()->isAdmin())
                            <form action="{{ route('admin.documents.destroy', $document->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
                @endforeach
            </div>
        @endforeach
    @endif
</div>
@endsection
