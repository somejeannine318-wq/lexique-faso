@extends('layout')
@section('contenu')
    <h1>Modifier un mot</h1>
    <form method="POST" action="{{ route('mots.update', $mot) }}">
        @method('PUT') {{-- indique qu'il s'agit d'une modification --}}
        @include('mots._form')
    </form>
@endsection