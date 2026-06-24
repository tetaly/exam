@extends('layouts.app')

@section('title', $employee->prenom.' '.$employee->nom)

@section('content')
    <div class="page-title">
        <h1>Fiche de l’employé</h1>
        <a class="btn" href="{{ route('employees.edit', $employee) }}">Modifier</a>
    </div>

    <div class="card employee-profile">
        <div>
            @if ($employee->photo)
                <img class="profile-photo" src="{{ asset('storage/'.$employee->photo) }}" alt="Photo de {{ $employee->prenom }}">
            @else
                <div class="profile-photo placeholder">Pas de photo</div>
            @endif
        </div>

        <div class="profile-info">
            <h2>{{ $employee->prenom }} {{ $employee->nom }}</h2>
            <p><strong>E-mail :</strong> {{ $employee->email }}</p>
            <p><strong>Fonction :</strong> {{ $employee->fonction }}</p>
            <p><strong>Département :</strong> {{ $employee->department->nom }}</p>
            <p><strong>Salaire :</strong> {{ number_format($employee->salaire, 2, ',', ' ') }} DH</p>
            <p><strong>Date d’embauche :</strong> {{ $employee->date_embauche->format('d/m/Y') }}</p>
        </div>
    </div>
@endsection
