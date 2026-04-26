@extends('layouts.app')

@section('title', 'Demandes de logement - Admin UREK')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Demandes de Logement</h1>
            <p class="text-muted">Total: <strong>{{ \App\Models\DemandeLogement::count() }}</strong> demandes</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.housing.export') }}" class="btn btn-success">
                <i class="fas fa-download"></i> Exporter CSV
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">Statut</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Tous</option>
                        <option value="pending" {{ request('status')=='pending' ? 'selected' : '' }}>En attente</option>
                        <option value="contacted" {{ request('status')=='contacted' ? 'selected' : '' }}>Contacté</option>
                        <option value="helped" {{ request('status')=='helped' ? 'selected' : '' }}>Aidé</option>
                        <option value="archived" {{ request('status')=='archived' ? 'selected' : '' }}>Archivé</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="search" class="form-label">Rechercher</label>
                    <input type="text" name="search" id="search" class="form-control" placeholder="Nom, email, téléphone..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">Filtrer</button>
                    <a href="{{ route('admin.housing.requests') }}" class="btn btn-secondary">Réinitialiser</a>
                </div>
            </form>
        </div>
    </div>

    @if($requests->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Aucune demande trouvée.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nom & Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Niveau</th>
                        <th>Faculté</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                    <tr>
                        <td>
                            <strong>{{ $req->prenom }} {{ $req->nom }}</strong>
                        </td>
                        <td>{{ $req->email }}</td>
                        <td>{{ $req->telephone }}</td>
                        <td><span class="badge bg-info">{{ $req->niveau }}</span></td>
                        <td>{{ $req->faculte }}</td>
                        <td>
                            <span class="badge bg-{{ $req->status === 'pending' ? 'warning' : ($req->status === 'contacted' ? 'info' : ($req->status === 'helped' ? 'success' : 'secondary')) }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </td>
                        <td><small>{{ $req->created_at->format('d/m/Y') }}</small></td>
                        <td>
                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detail{{ $req->id }}">
                                Voir détail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $requests->links() }}
        </div>
    @endif
</div>

<!-- Modals pour chaque demande -->
@forelse($requests as $req)
<div class="modal fade" id="detail{{ $req->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Détails - {{ $req->prenom }} {{ $req->nom }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nom:</strong> {{ $req->nom }}<br>
                        <strong>Prénom:</strong> {{ $req->prenom }}<br>
                        <strong>Email:</strong> <a href="mailto:{{ $req->email }}">{{ $req->email }}</a><br>
                        <strong>Téléphone:</strong> {{ $req->telephone }}
                    </div>
                    <div class="col-md-6">
                        <strong>Niveau:</strong> {{ $req->niveau }}<br>
                        <strong>Faculté:</strong> {{ $req->faculte }}<br>
                        <strong>Département:</strong> {{ $req->departement }}<br>
                        <strong>Commune:</strong> {{ $req->commune }}
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Famille à Dakar:</strong> {{ $req->famille_dakar ? 'Oui (' . $req->lieu_famille . ')' : 'Non' }}<br>
                        <strong>Est logé actuellement:</strong> {{ $req->est_loge ? 'Oui' : 'Non' }}
                    </div>
                    <div class="col-md-6">
                        <strong>Date:</strong> {{ $req->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>

                @if($req->commentaire)
                    <div class="mb-3">
                        <strong>Commentaires:</strong><br>
                        <p class="text-muted">{{ $req->commentaire }}</p>
                    </div>
                @endif

                <hr>

                <form action="{{ route('admin.housing.updateStatus', $req->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status{{ $req->id }}" class="form-label">Mettre à jour le statut</label>
                        <select name="status" id="status{{ $req->id }}" class="form-select">
                            <option value="pending" {{ $req->status === 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="contacted" {{ $req->status === 'contacted' ? 'selected' : '' }}>Contacté</option>
                            <option value="helped" {{ $req->status === 'helped' ? 'selected' : '' }}>Aidé</option>
                            <option value="archived" {{ $req->status === 'archived' ? 'selected' : '' }}>Archivé</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="notes{{ $req->id }}" class="form-label">Notes admin</label>
                        <textarea name="notes" id="notes{{ $req->id }}" rows="3" class="form-control">{{ $req->notes_admin }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@empty
@endforelse

@endsection