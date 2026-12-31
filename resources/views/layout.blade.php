<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lexique Faso</title>
    <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">
    <a href="{{ route('mots.index') }}" class="btn btn-link">Accueil</a>
    <a href="{{ route('mots.create') }}" class="btn btn-success">Ajouter</a>
    <a href="{{ route('mots.dujour') }}" class="btn btn-warning">Mot du jour</a>
    @if (session('ok'))
        <div class="alert alert-success mt-2">{{ session('ok') }}</div>
    @endif
    @yield('contenu')
</body>
</html>