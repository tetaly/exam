@extends('layouts.app')

@section('title', $department->nom)

@section('content')
    <div class="page-title">
        <div>
            <h1>{{ $department->nom }}</h1>
            <p>{{ $department->localisation }}</p>
        </div>
        <a class="btn" href="{{ route('departments.edit', $department) }}">Modifier</a>
    </div>

    <div class="card">
        <h2>Description</h2>
        <p>{{ $department->description ?: 'Aucune description.' }}</p>
    </div>

    <div class="card">
        <h2>Employés du département</h2>
        @if ($department->employees->isEmpty())
            <p class="empty">Aucun employé dans ce département.</p>
        @else
            <ul class="simple-list">
                @foreach ($department->employees as $employee)
                    <li>
                        <a href="{{ route('employees.show', $employee) }}">
                            {{ $employee->prenom }} {{ $employee->nom }}
                        </a>
                        — {{ $employee->fonction }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
