@extends('layouts.app')

@section('title', 'Recherche de logement - UREK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Fil d'Ariane -->
            <!-- <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('housing.index') }}">Logement</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Formulaire de recherche</li>
                </ol>
            </nav> -->

            <!-- En-tête -->
            <div class="text-center mb-5">
                <h1 class="display-5 fw-bold text-primary mb-3">
                    <i class="fas fa-home me-2"></i>Recherche de logement
                </h1>
                <p class="lead text-muted">
                    L'Amicale UREK est là pour vous aider. 
                    Remplissez ce formulaire pour que nous puissions mieux comprendre vos besoins.
                </p>
                <div class="alert alert-info d-inline-flex align-items-center">
                    <i class="fas fa-info-circle fa-2x me-3"></i>
                    <div>
                        <strong>Confidentialité :</strong> Vos informations sont uniquement utilisées par l'amicale pour vous aider.
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="card border-0 shadow-lg">
                <div class="card-body p-4 p-lg-5">
                    <form action="{{ route('housing.store') }}" method="POST">
                        @csrf

                        <!-- Section 1: Identité -->
                        <div class="form-section mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>Informations personnelles
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                                           value="{{ old('nom') }}" required>
                                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror" 
                                           value="{{ old('prenom') }}" required>
                                    @error('prenom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                                    <input type="tel" name="telephone" class="form-control @error('telephone') is-invalid @enderror" 
                                           value="{{ old('telephone') }}" required placeholder="77 123 45 67">
                                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email') }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Commune <span class="text-danger">*</span></label>
                                    <input type="text" name="commune" class="form-control @error('commune') is-invalid @enderror" 
                                           value="{{ old('commune') }}" required placeholder="Ex: Kaolack, Madakhoune, Taiba Niassene...">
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
                                        <option value="L1" {{ old('niveau') == 'L1' ? 'selected' : '' }}>L1</option>
                                        <option value="L2" {{ old('niveau') == 'L2' ? 'selected' : '' }}>L2</option>
                                        <option value="L3" {{ old('niveau') == 'L3' ? 'selected' : '' }}>L3</option>
                                        <option value="M1" {{ old('niveau') == 'M1' ? 'selected' : '' }}>M1</option>
                                        <option value="M2" {{ old('niveau') == 'M2' ? 'selected' : '' }}>M2</option>
                                        <option value="DR" {{ old('niveau') == 'DR' ? 'selected' : '' }}>Doctorat</option>
                                    </select>
                                    @error('niveau') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Faculté <span class="text-danger">*</span></label>
                                    <input type="text" name="faculte" class="form-control @error('faculte') is-invalid @enderror" 
                                           value="{{ old('faculte') }}" required placeholder="Ex: FST, FMPO, ESP...">
                                    @error('faculte') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Département <span class="text-danger">*</span></label>
                                    <input type="text" name="departement" class="form-control @error('departement') is-invalid @enderror" 
                                           value="{{ old('departement') }}" required placeholder="Ex: MPI, PC, Médecine...">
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
                                                   id="famille_oui" value="1" {{ old('famille_dakar') == '1' ? 'checked' : '' }} 
                                                   onclick="toggleLieuFamille(true)">
                                            <label class="form-check-label" for="famille_oui">Oui</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="famille_dakar" 
                                                   id="famille_non" value="0" {{ old('famille_dakar') == '0' ? 'checked' : '' }} 
                                                   onclick="toggleLieuFamille(false)">
                                            <label class="form-check-label" for="famille_non">Non</label>
                                        </div>
                                    </div>
                                    @error('famille_dakar') <div class="text-danger small">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6" id="lieu_famille_container" 
                                     style="{{ old('famille_dakar') == '1' ? '' : 'display: none;' }}">
                                    <label class="form-label">Quartier <span class="text-danger">*</span></label>
                                    <input type="text" name="lieu_famille" class="form-control @error('lieu_famille') is-invalid @enderror" 
                                           value="{{ old('lieu_famille') }}" placeholder="Ex: Ouakam, Sacré-Cœur...">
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
                                                   id="loge_oui" value="1" {{ old('est_loge') == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="loge_oui">
                                                Oui, j'ai un logement
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="est_loge" 
                                                   id="loge_non" value="0" {{ old('est_loge') == '0' ? 'checked' : '' }}>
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
                                              rows="4" placeholder="">{{ old('commentaire') }}</textarea>
                                    @error('commentaire') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Validation -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="confirmation" required>
                            <label class="form-check-label" for="confirmation">
                                Je certifie que les informations fournies sont exactes et j'accepte d'être contacté par l'UREK pour logement.
                            </label>
                        </div>

                        <!-- Boutons -->
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('housing.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fas fa-paper-plane me-2"></i>Envoyer ma demande
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light text-center py-3">
                    <p class="mb-0 small">
                        <i class="fas fa-edit me-1"></i>
                        Après soumission, vous recevrez un lien pour modifier vos informations si nécessaire.
                    </p>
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
</script>

<style>
.form-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border-left: 3px solid var(--primary-color);
}
</style>
@endsection