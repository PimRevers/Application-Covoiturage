@extends('layouts.dashboard')

@section('title', 'Covoit Application')

@section('content')
    <h2 class="page-employes-title">Liste des employés</h2>

    @if (session('error'))
        <p class="show-alert show-alert-error">{{ session('error') }}</p>
    @endif

    <table class="employes-table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employes as $employe)
            <tr>
                <td>{{ $employe->nom }}</td>
                <td>{{ $employe->prenom }}</td>
                <td>{{ $employe->email }}</td>
                <td>
                    <a href="{{ route('employes.show', $employe->id) }}"
                       class="employes-action-link">
                        Voir
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection