@extends('layouts.app')

@section('title', $document->title . ' - UREK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-file"></i> {{ $document->title }}
                    </h5>
                    <span class="badge bg-light text-primary">{{ strtoupper($document->file_type) }}</span>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Aperçu du document</h6>
                        <!-- PDF Viewer -->
                        <div class="pdf-viewer" style="border: 1px solid #ddd; border-radius: 5px; overflow: hidden; background: #f5f5f5;">
                            @if($document->file_type === 'pdf')
                                <iframe 
                                    src="{{ asset('storage/' . $document->file_path) }}" 
                                    style="width: 100%; height: 600px; border: none;"
                                    frameborder="0">
                                </iframe>
                            @else
                                <div class="alert alert-info p-5 mb-0 text-center">
                                    <i class="fas fa-file-alt fa-3x mb-3"></i>
                                    <p class="mb-0">Ce document est au format <strong>{{ strtoupper($document->file_type) }}</strong> et ne peut pas être prévisualisé directement.</p>
                                    <p class="text-muted small mt-2">Veuillez le télécharger pour le consulter.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted">Description</h6>
                        <p>{{ $document->description ?? '<em class="text-muted">Pas de description disponible</em>' }}</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted">Informations</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-tag text-primary"></i> 
                                        <small>Catégorie: </small> 
                                        <strong>{{ $document->category }}</strong>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-graduation-cap text-success"></i> 
                                        <small>Faculté: </small> 
                                        <strong>{{ $document->faculty }}</strong>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-book text-warning"></i> 
                                        <small>Matière: </small> 
                                        <strong>{{ $document->subject }}</strong>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-calendar text-info"></i> 
                                        <small>Publié le: </small> 
                                        <strong>{{ $document->created_at->format('d/m/Y H:i') }}</strong>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-download text-danger"></i> 
                                        <small>Téléchargements: </small> 
                                        <strong>{{ $document->download_count }}</strong>
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-file-pdf text-secondary"></i> 
                                        <small>Taille: </small> 
                                        <strong>{{ number_format($document->file_size / 1024 / 1024, 2) }} MB</strong>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        @if(auth()->check())
                            <a href="{{ route('documents.download', $document->id) }}" class="btn btn-primary" download>
                                <i class="fas fa-download"></i> Télécharger
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                <i class="fas fa-download"></i> Se connecter pour télécharger
                            </a>
                        @endif
                        <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Retour à la bibliothèque
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.pdf-viewer {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>
@endsection
