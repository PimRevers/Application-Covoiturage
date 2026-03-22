@extends('layouts.dashboard')

@section('title', 'Covoit Application')

@section('content')
	
@include('partials.nav')

	<h2 class="show-page-title">Voiture</h2>

	<section class="car-summary-grid">
		
		@include('partials.infoVoiture', ['vehicule' => $vehicule->modele, 'key' => 'Modele'])
		@include('partials.infoVoiture', ['vehicule' => $vehicule->nbr_places, 'key' => 'NbPlaces'])

	</section>

	@include('partials.infoEmploye', ['employe' => $vehicule->employe])
	
@endsection
