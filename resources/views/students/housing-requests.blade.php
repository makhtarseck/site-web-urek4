@extends('layouts.app')

@section('title', 'Demandes de logement - UREK')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Demandes de logement</h1>
            <p class="text-muted">Total: <strong>{{ \App\Models\DemandeLogement::count() }}</strong> demandes</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour aux étudiants
            </a>
        </div>
    </div>

    @if($requests->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Aucune demande de logement enregistrée.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Étudiant</th>
                        <th>Email</th>
                        <th>Budget</th>
                        <th>Zone préférée</th>
                        <th>Statut</th>
                        <th>Date de demande</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                    <tr>
                        <td>
                            <strong>{{ $request->student->name }}</strong>
                        </td>
                        <td>{{ $request->student->email }}</td>
                        <td>{{ $request->budget_range ?? 'Non spécifié' }} DH</td>
                        <td>{{ $request->preferred_area ?? 'Non spécifié' }}</td>
                        <td>
                            <span class="badge bg-{{ $request->status === 'approved' ? 'success' : ($request->status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.students.show', $request->student->id) }}" class="btn btn-sm btn-info" title="Voir l'étudiant">
                                <i class="fas fa-eye"></i>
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
@endsection
