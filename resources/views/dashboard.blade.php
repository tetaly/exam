@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="page-title">
        <div>
            <h1>Tableau de bord</h1>
            <p>Bienvenue, {{ auth()->user()->name }}.</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h2>{{ $nombreDepartements }}</h2>
            <p>Départements</p>
        </div>
        <div class="stat-card">
            <h2>{{ $nombreEmployes }}</h2>
            <p>Employés</p>
        </div>
        <div class="stat-card">
            <h2>{{ number_format($masseSalariale, 2, ',', ' ') }} DH</h2>
            <p>Masse salariale</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Derniers employés ajoutés</h2>
            <a class="btn" href="{{ route('employees.create') }}">Ajouter un employé</a>
        </div>

        @if ($derniersEmployes->isEmpty())
            <p class="empty">Aucun employé enregistré.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nom complet</th>
                            <th>Fonction</th>
                            <th>Département</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($derniersEmployes as $employee)
                            <tr>
                                <td>{{ $employee->prenom }} {{ $employee->nom }}</td>
                                <td>{{ $employee->fonction }}</td>
                                <td>{{ $employee->department->nom }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
