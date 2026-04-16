<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Employées</title>
    <!-- Bootstrap CDN -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">
        <h1>Liste des employées</h1>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <div class="container mt-4">
        <div class="card shadow p-4" style="max-width: 500px;">
            <h3 class="mb-3">Ajouter un employé</h3>

            <form action="{{ route('employes.enregistrer') }}" method="POST">
                @csrf

                <div class="mb-3"> 
                    <label class="form-label">Nom</label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" value="{{ old('nom') }}">
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer</button>
                <a href="{{ route('employes.index') }}" class="btn btn-secondary">Annuler</a>
                
                <button type="submit" class="btn btn-danger">Modifier</button>
                <a href="{{ route('employees.index') }}"class="btn btn-secondary">Modifier</a>
            </form>
        </div>
    </div>
</body>

</html>