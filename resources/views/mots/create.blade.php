@extends('layout')
@section('contenu')
    <h1>Ajouter un mot</h1>
    <form method="POST" action="{{ route('mots.store') }}">
        @include('mots._form')
    </form>
@endsection