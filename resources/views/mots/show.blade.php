@extends('layout')
@section('contenu')
    <h1>{{ $mot->mot_francais }} : {{ $mot->traduction }}</h1>
    <p>Langue : {{ $mot->langue->nom }}</p>
    <p>Catégorie : {{ $mot->categorie->nom }}</p>
    <p>Prononciation : {{ $mot->prononciation }}</p>
    <p>Exemple : {{ $mot->exemple_phrase }}</p>
    <a href="{{ route('mots.edit', $mot) }}" class="btn btn-primary">Modifier</a>
    <form method="POST" action="{{ route('mots.destroy', $mot) }}" class="d-inline"
            onsubmit="return confirm('Supprimer ce mot ?')"> {{-- confirmation --}}
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Supprimer</button>
    </form>
@endsection