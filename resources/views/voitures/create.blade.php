@extends('layouts.dashboard')

@section('title', 'Covoit Application')

@section('content')
@include('partials.nav')

    <h2 class="show-page-title">Ajouter une voiture</h2>

    <p class="show-status-line">
        L'employe <strong>{{ $employe->prenom }} {{ $employe->nom }}</strong> ne possede aucune voiture.
    </p>

    @include('partials.infoEmploye', ['employe' => $employe])

    <form action="{{ route('vehicules.store') }}" method="POST" class="show-add-car-form">
        @csrf
        <input type="hidden" name="employe_id" value="{{ $employe->id }}">

        <h4>Formulaire voiture</h4>

        <div class="show-form-row">
            <label for="modele">Modele</label>
            <input id="modele" name="modele" type="text" value="{{ old('modele') }}" required>
        </div>

        <div class="show-form-row">
            <label for="nbr_places">Nombre de places</label>
            <input id="nbr_places" name="nbr_places" type="number" min="1" value="{{ old('nbr_places') }}" required>
        </div>

        <button type="submit" class="show-add-car-btn">Ajouter la voiture</button>
    </form>
@endsection
