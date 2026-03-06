@extends('layouts.app')

@section('title', 'Modifier ma demande - UREK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Fil d'Ariane -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('housing.index') }}">Logement</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Modifier ma demande</li>
                </ol>
            </nav>

            <!-- En-tête -->
            <div class="text-center mb-4">
                <h1 class="display-5 fw-bold text-primary mb-3">
                    <i class="fas fa-edit me-2"></i>Modifier ma demande
                </h1>
                <p class="lead text-muted">
                    Vous pouvez modifier vos informations ci-dessous.
                </p>
            </div>

            <!-- Messages de succès -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Formulaire de modification -->
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0">
                        <i class="fas fa-user me-2"></i>Vos informations personnelles
                    </h4>
                </div>
                <div class="card-body p-4 p-lg-5">
                    <form action="{{ route('housing.update', $demande->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Section 1: Identité -->
                        <div class="form-section mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>Informations personnelles
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                                           value="{{ old('nom', $demande->nom) }}" required>
                                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" 
                                           value="{{ old('prenom', $demande->prenom) }}" required>
                                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                                    <input type="tel" name="telephone" class="form-control @error('telephone') is-invalid @enderror" 
                                           value="{{ old('telephone', $demande->telephone) }}" required placeholder="77 123 45 67">
                                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email', $demande->email) }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Commune <span class="text-danger">*</span></label>
                                    <input type="text" name="commune" class="form-control @error('commune') is-invalid @enderror" 
                                           value="{{ old('commune', $demande->commune) }}" required placeholder="Ex: Ouakam, Fann, Médina...">
                                    @error('commune') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Études -->
                        <div class="form-section mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-graduation-cap me-2"></i>Informations académiques
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Niveau <span class="text-danger">*</span></label>
                                    <select name="niveau" class="form-select @error('niveau') is-invalid @enderror" required>
                                        <option value="">Sélectionnez</option>
                                        <option value="L1" {{ old('niveau', $demande->niveau) == 'L1' ? 'selected' : '' }}>L1</option>
                                        <option value="L2" {{ old('niveau', $demande->niveau) == 'L2' ? 'selected' : '' }}>L2</option>
                                        <option value="L3" {{ old('niveau', $demande->niveau) == 'L3' ? 'selected' : '' }}>L3</option>
                                        <option value="M1" {{ old('niveau', $demande->niveau) == 'M1' ? 'selected' : '' }}>M1</option>
                                        <option value="M2" {{ old('niveau', $demande->niveau) == 'M2' ? 'selected' : '' }}>M2</option>
                                        <option value="DR" {{ old('niveau', $demande->niveau) == 'DR' ? 'selected' : '' }}>Doctorat</option>
                                    </select>
                                    @error('niveau') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Faculté <span class="text-danger">*</span></label>
                                    <input type="text" name="faculte" class="form-control @error('faculte') is-invalid @enderror" 
                                           value="{{ old('faculte', $demande->faculte) }}" required placeholder="Ex: FST, FMPO, ESP...">
                                    @error('faculte') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Département <span class="text-danger">*</span></label>
                                    <input type="text" name="departement" class="form-control @error('departement') is-invalid @enderror" 
                                           value="{{ old('departement', $demande->departement) }}" required placeholder="Ex: Informatique, Médecine...">
                                    @error('departement') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Situation familiale -->
                        <div class="form-section mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-family me-2"></i>Situation à Dakar
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Avez-vous une famille à Dakar ? <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="famille_dakar" 
                                                   id="famille_oui" value="1" {{ old('famille_dakar', $demande->famille_dakar) == '1' ? 'checked' : '' }} 
                                                   onclick="toggleLieuFamille(true)">
                                            <label class="form-check-label" for="famille_oui">Oui</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="famille_dakar" 
                                                   id="famille_non" value="0" {{ old('famille_dakar', $demande->famille_dakar) == '0' ? 'checked' : '' }} 
                                                   onclick="toggleLieuFamille(false)">
                                            <label class="form-check-label" for="famille_non">Non</label>
                                        </div>
                                    </div>
                                    @error('famille_dakar') <div class="text-danger small">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6" id="lieu_famille_container" 
                                     style="{{ old('famille_dakar', $demande->famille_dakar) == '1' ? '' : 'display: none;' }}">
                                    <label class="form-label">Quartier <span class="text-danger">*</span></label>
                                    <input type="text" name="lieu_famille" class="form-control @error('lieu_famille') is-invalid @enderror" 
                                           value="{{ old('lieu_famille', $demande->lieu_famille) }}" placeholder="Ex: Ouakam, Sacré-Cœur...">
                                    @error('lieu_famille') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Situation logement -->
                        <div class="form-section mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-bed me-2"></i>Situation de logement
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Êtes-vous actuellement logé à Dakar ? <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="est_loge" 
                                                   id="loge_oui" value="1" {{ old('est_loge', $demande->est_loge) == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="loge_oui">
                                                Oui, j'ai un logement
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="est_loge" 
                                                   id="loge_non" value="0" {{ old('est_loge', $demande->est_loge) == '0' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="loge_non">
                                                Non, je cherche un logement
                                            </label>
                                        </div>
                                    </div>
                                    @error('est_loge') <div class="text-danger small">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Section 5: Commentaire -->
                        <div class="form-section mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-comment me-2"></i>Précisions
                            </h5>
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label">Dites-nous ce que vous recherchez ou vos questions</label>
                                    <textarea name="commentaire" class="form-control @error('commentaire') is-invalid @enderror" 
                                              rows="4" placeholder="Ex: Budget, quartier préféré, type de logement, colocation, besoins spécifiques...">{{ old('commentaire', $demande->commentaire) }}</textarea>
                                    @error('commentaire') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Validation -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="confirmation" required>
                            <label class="form-check-label" for="confirmation">
                                Je certifie que les informations fournies sont exactes.
                            </label>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('housing.merci', $demande->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-save me-2"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            Dernière modification: {{ $demande->updated_at->format('d/m/Y à H:i') }}
                        </small>
                        <small class="text-muted">
                            <i class="fas fa-lock me-1"></i>Données confidentielles
                        </small>
                    </div>
                </div>
            </div>

            <!-- Information supplémentaire -->
            <div class="alert alert-info mt-4">
                <div class="d-flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle fa-2x"></i>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="alert-heading">Pourquoi modifier vos informations ?</h5>
                        <p class="mb-0">
                            Si votre situation change (nouveau logement, changement de contact, etc.), 
                            n'hésitez pas à mettre à jour vos informations pour que l'UREK puisse mieux vous aider.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleLieuFamille(show) {
    const container = document.getElementById('lieu_famille_container');
    const input = container.querySelector('input');
    
    container.style.display = show ? 'block' : 'none';
    input.required = show;
}

// Initialisation au chargement
document.addEventListener('DOMContentLoaded', function() {
    const familleOui = document.getElementById('famille_oui');
    if (familleOui && familleOui.checked) {
        document.getElementById('lieu_famille_container').style.display = 'block';
    }
});
</script>

<style>
.form-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border-left: 3px solid var(--primary-color);
}

.form-section:hover {
    background: #ffffff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
</style>
@endsection