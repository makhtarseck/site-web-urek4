@extends('layouts.app')

@section('title', 'Ajouter un document - UREK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-plus"></i> Ajouter un nouveau document
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom du document *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">Fichier *</label>
                            <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip,.ppt,.pptx" required>
                            <small class="text-muted">Formats acceptés: PDF, DOC, DOCX, XLS, XLSX, ZIP, PPT, PPTX</small>
                            @error('file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="category" class="form-label">Catégorie *</label>
                                <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                    <option value="">-- Choisir --</option>
                                    <option value="Cours" {{ old('category')=='Cours' ? 'selected' : '' }}>Cours</option>
                                    <option value="TD" {{ old('category')=='TD' ? 'selected' : '' }}>TD</option>
                                    <option value="TP" {{ old('category')=='TP' ? 'selected' : '' }}>TP</option>
                                    <option value="Examen" {{ old('category')=='Examen' ? 'selected' : '' }}>Examen</option>
                                    <option value="Correction" {{ old('category')=='Correction' ? 'selected' : '' }}>Correction</option>
                                    <option value="Autre" {{ old('category')=='Autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="faculty" class="form-label">Faculté *</label>
                                <select class="form-select @error('faculty') is-invalid @enderror" id="faculty" name="faculty" required>
                                    <option value="">-- Choisir --</option>
                                    <option value="Médecine" {{ old('faculty')=='Médecine' ? 'selected' : '' }}>Médecine</option>
                                    <option value="Droit" {{ old('faculty')=='Droit' ? 'selected' : '' }}>Droit</option>
                                    <option value="Sciences" {{ old('faculty')=='Sciences' ? 'selected' : '' }}>Sciences</option>
                                    <option value="Lettres" {{ old('faculty')=='Lettres' ? 'selected' : '' }}>Lettres</option>
                                    <option value="Sciences Economiques" {{ old('faculty')=='Sciences Economiques' ? 'selected' : '' }}>Sciences Economiques</option>
                                    <option value="Ingénierie" {{ old('faculty')=='Ingénierie' ? 'selected' : '' }}>Ingénierie</option>
                                    <option value="Toutes" {{ old('faculty')=='Toutes' ? 'selected' : '' }}>Toutes</option>
                                </select>
                                @error('faculty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="year" class="form-label">Année *</label>
                                <input type="number" min="1" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year') }}" required>
                                @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="subject" class="form-label">Matière *</label>
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
                                @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="teacher" class="form-label">Enseignant</label>
                                <input type="text" class="form-control @error('teacher') is-invalid @enderror" id="teacher" name="teacher" value="{{ old('teacher') }}">
                                @error('teacher')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Ajouter le document
                            </button>
                            <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
