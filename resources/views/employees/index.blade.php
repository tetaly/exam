@extends('layouts.app')

@section('title', 'Employés')

@section('content')
    <div class="page-title">
        <div>
            <h1>Employés</h1>
            <p>Liste du personnel de l’entreprise.</p>
        </div>
        <a class="btn" href="{{ route('employees.create') }}">Nouvel employé</a>
    </div>

    <div class="card">
        @if ($employees->isEmpty())
            <p class="empty">Aucun employé enregistré.</p>
        @else
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Nom complet</th>
                            <th>E-mail</th>
                            <th>Fonction</th>
                            <th>Département</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td>
                                    @if ($employee->photo)
                                        <img class="avatar" src="{{ asset('storage/'.$employee->photo) }}" alt="Photo">
                                    @else
                                        <div class="avatar placeholder">?</div>
                                    @endif
                                </td>
                                <td>{{ $employee->prenom }} {{ $employee->nom }}</td>
                                <td>{{ $employee->email }}</td>
                                <td>{{ $employee->fonction }}</td>
                                <td>{{ $employee->department->nom }}</td>
                                <td class="actions">
                                    <a href="{{ route('employees.show', $employee) }}">Voir</a>
                                    <a href="{{ route('employees.edit', $employee) }}">Modifier</a>
                                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" onsubmit="return confirm('Supprimer cet employé ?')">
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
