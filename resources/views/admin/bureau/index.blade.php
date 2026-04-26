@extends('layouts.app')

@section('title', 'Gestion du Bureau - UREK Admin')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Gestion du Bureau</h1>
            <p class="text-muted">Gérez les membres du bureau UREK</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.bureau.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Ajouter un membre
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th>
                        <th>Nom</th>
                        <th>Poste</th>
                        <th>Faculté</th>
                        <th>Niveau</th>
                        <th>Commune</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>
                                @if($member->photo)
                                    <img src="{{ asset('storage/' . $member->photo) }}" 
                                         alt="{{ $member->name }}" 
                                         class="rounded" 
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <i class="fas fa-user-circle fa-2x text-secondary"></i>
                                @endif
                            </td>
                            <td><strong>{{ $member->name }}</strong></td>
                            <td>{{ $member->position }}</td>
                            <td>{{ $member->faculty ?? '-' }}</td>
                            <td>{{ $member->level ?? '-' }}</td>
                            <td>{{ $member->commune ?? '-' }}</td>
                            <td>{{ $member->email ?? '-' }}</td>
                            <td>{{ $member->phone ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $member->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $member->is_active ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.bureau.edit', $member->id) }}" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.bureau.destroy', $member->id) }}" 
                                      method="POST" 
                                      style="display: inline;"
                                      onsubmit="return confirm('Confirmer la suppression?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                Aucun membre du bureau
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection