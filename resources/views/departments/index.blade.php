@extends('layouts.app')

@section('title', 'Départements')

@section('content')
    <div class="page-title">
        <div>
            <h1>Départements</h1>
            <p>Liste des départements de l’entreprise.</p>
        </div>
        <a class="btn" href="{{ route('departments.create') }}">Nouveau département</a>
    </div>

    <div class="card">
        @if ($departments->isEmpty())
            <p class="empty">Aucun département enregistré.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Localisation</th>
                            <th>Employés</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($departments as $department)
                            <tr>
                                <td>{{ $department->nom }}</td>
                                <td>{{ $department->localisation }}</td>
                                <td>{{ $department->employees_count }}</td>
                                <td class="actions">
                                    <a href="{{ route('departments.show', $department) }}">Voir</a>
                                    <a href="{{ route('departments.edit', $department) }}">Modifier</a>
                                    <form action="{{ route('departments.destroy', $department) }}" method="POST" onsubmit="return confirm('Supprimer ce département ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="link-danger" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
