@extends('layout')
@section('contenu')
<form method="GET" class="d-flex gap-2 my-3"> {{-- filtres et recherche --}}
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Rechercher">
    <select name="langue_id" class="form-select">
        <option value="">Toutes les langues</option>
        @foreach ($langues as $l)
            <option value="{{ $l->id }}" @selected(request('langue_id') == $l->id)>
                {{ $l->nom }}</option>
        @endforeach
    </select>
    <select name="categorie_id" class="form-select">
        <option value="">Toutes les catégories</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @selected(request('categorie_id') == $c->id)>
                {{ $c->nom }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary">Filtrer</button>
</form>
<table class="table">
    <tr><th>Français</th><th>Traduction</th><th>Langue</th><th>Catégorie</th></tr>
    @forelse ($mots as $mot)
        <tr>

            <td><a href="{{ route('mots.show', $mot) }}">{{ $mot->mot_francais }}</a></td>
            <td>{{ $mot->traduction }}</td>
            <td>{{ $mot->langue->nom }}</td>
            <td>{{ $mot->categorie->nom }}</td>
        </tr>
    @empty
        <tr><td colspan="4">Aucun mot trouvé.</td></tr>
    @endforelse
</table>
{{ $mots->links() }}  {{-- numéros de page --}}
@endsection