@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter une Employée</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control @error('nom') is-invalid @enderror" 
                   id="nom" name="nom" value="{{ old('nom') }}">
            @error('nom')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control @error('prenom') is-invalid @enderror" 
                   id="prenom" name="prenom" value="{{ old('prenom') }}">
            @error('prenom')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                   id="email" name="email" value="{{ old('email') }}">
            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label for="poste" class="form-label">Poste</label>
            <input type="text" class="form-control @error('poste') is-invalid @enderror" 
                   id="poste" name="poste" value="{{ old('poste') }}">
            @error('poste')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>

        <div class="mb-3">
            <label for="salaire" class="form-label">Salaire</label>
            <input type="number" step="0.01" class="form-control @error('salaire') is-invalid @enderror" 
                   id="salaire" name="salaire" value="{{ old('salaire') }}">
            @error('salaire')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Créer</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
