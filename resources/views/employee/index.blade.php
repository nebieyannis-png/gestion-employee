@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des Employées</h1>

    <a href="{{ route('employees.create') }}" class="btn btn-primary mb-3">
        Ajouter une employée
    </a>

    @if($message = Session::get('success'))
        <div class="alert alert-success">
            {{ $message }}
        </div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Poste</th>
                <th>Salaire</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
                <tr>
                    <td>{{ $employee->nom }}</td>
                    <td>{{ $employee->prenom }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->poste }}</td>
                    <td>{{ $employee->salaire }}</td>
                    <td>
                        {{-- Bouton modifier --}}
                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning btn-sm">
                            Modifier
                        </a>

                        {{-- Bouton supprimer --}}
                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet employée ?')">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection