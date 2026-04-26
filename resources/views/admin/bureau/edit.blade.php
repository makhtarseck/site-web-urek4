@extends('layouts.app')

@section('title', 'Modifier membre du bureau - UREK')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Modifier membre</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.bureau.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom *</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $member->name) }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="position" class="form-label">Position *</label>
                            <input type="text" name="position" id="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position', $member->position) }}" required>
                            @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="faculty" class="form-label">Faculté</label>
                            <input type="text" name="faculty" id="faculty" class="form-control @error('faculty') is-invalid @enderror" value="{{ old('faculty', $member->faculty) }}">
                            @error('faculty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="level" class="form-label">Niveau (L1, L2, ...)</label>
                                <input type="text" name="level" id="level" class="form-control @error('level') is-invalid @enderror" value="{{ old('level', $member->level) }}">
                                @error('level') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="commune" class="form-label">Commune</label>
                                <input type="text" name="commune" id="commune" class="form-control @error('commune') is-invalid @enderror" value="{{ old('commune', $member->commune) }}">
                                @error('commune') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Téléphone</label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $member->phone) }}">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $member->email) }}">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $member->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label for="photo" class="form-label">Photo</label>
                            <input type="file" name="photo" id="photo" class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if($member->photo)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $member->photo) }}" alt="Photo" width="80">
                                </div>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="order" class="form-label">Ordre</label>
                                <input type="number" min="0" name="order" id="order" class="form-control @error('order') is-invalid @enderror" value="{{ old('order', $member->order) }}">
                                @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="is_active" class="form-label">Actif</label>
                                <select name="is_active" id="is_active" class="form-select">
                                    <option value="1" {{ old('is_active', $member->is_active) == '1' ? 'selected' : '' }}>Oui</option>
                                    <option value="0" {{ old('is_active', $member->is_active) == '0' ? 'selected' : '' }}>Non</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Mettre à jour</button>
                        <a href="{{ route('admin.bureau.index') }}" class="btn btn-secondary">Annuler</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection