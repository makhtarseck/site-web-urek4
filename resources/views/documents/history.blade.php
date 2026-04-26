@extends('layouts.app')

@section('title', 'Mon historique de téléchargements - UREK')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Mon historique de téléchargements</h1>

    @if($downloads->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Vous n'avez encore téléchargé aucun document.
            <a href="{{ route('documents.index') }}" class="alert-link">Accéder à la bibliothèque</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Document</th>
                        <th>Matière</th>
                        <th>Faculté</th>
                        <th>Date du téléchargement</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($downloads as $download)
                    <tr>
                        <td>
                            <strong>{{ $download->document->title }}</strong><br>
                            <small class="text-muted">{{ $download->document->category }}</small>
                        </td>
                        <td>{{ $download->document->subject }}</td>
                        <td><span class="badge bg-secondary">{{ $download->document->faculty }}</span></td>
                        <td>{{ $download->downloaded_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('documents.download', $download->document->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-download"></i> Retélécharger
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $downloads->links() }}
        </div>
    @endif
</div>
@endsection