@extends('layouts.dashboard')

@section('title', 'Covoit Application')

@section('content')

@include('partials.nav')

    <h2 class="show-page-title">Profil Employe</h2>

    @if (session('error'))
        <p class="show-alert show-alert-error">{{ session('error') }}</p>
    @endif

    @include('partials.infoEmploye')

    <section class="show-activity-section">
        <h3>Activite</h3>

        <p class="show-status-line">
            <strong>Statut :</strong>
            <span>{{ $employe->getStatut() }}</span>
        </p>

        <div class="show-vehicle-search-row">
            <label for="modeleVoiture">Voiture</label>
            <input id="modeleVoiture" type="text" placeholder="Modele a chercher">
            <button type="button">Verifier</button>
            <span>Yes/No</span>
        </div>

        <div class="show-vehicle-list">
            @forelse ($employe->voitures as $voiture)
                <div class="show-vehicle-item">
                    <strong>Voiture {{ $loop->iteration }}</strong>
                    <a href="{{ route('vehicules.show', $voiture->id) }}" class="show-mini-btn">Voir</a>
                </div>
            @empty
                <p>Aucune voiture enregistree pour cet employe.</p>
            @endforelse
        </div>
    </section>
@endsection