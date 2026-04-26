@extends('layouts.app')

@section('title', 'Gestion des étudiants - UREK')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Tous les étudiants</h1>
            <p class="text-muted">Total: <strong>{{ \App\Models\User::where('role', 'student')->count() }}</strong> étudiants</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.housing.requests') }}" class="btn btn-info">
                <i class="fas fa-home"></i> Voir les demandes de logement
            </a>
        </div>
    </div>

    @if($students->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Aucun étudiant enregistré.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Date d'inscription</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>
                            <strong>{{ $student->name }}</strong>
                        </td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-info" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection
