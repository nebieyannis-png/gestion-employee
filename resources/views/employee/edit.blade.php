@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier une employée</h2>

    <form action="{{ route('employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $employee->nom) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $employee->prenom) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Poste</label>
            <input type="text" name="poste" class="form-control" value="{{ old('poste', $employee->poste) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Salaire</label>
            <input type="number" name="salaire" class="form-control" value="{{ old('salaire', $employee->salaire) }}">
        </div>

        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection