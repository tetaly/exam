@extends('layouts.app')

@section('title', 'Modifier un employé')

@section('content')
    <div class="page-title">
        <h1>Modifier l’employé</h1>
    </div>

    <div class="card form-card">
        <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('employees._form', ['buttonText' => 'Mettre à jour'])
        </form>
    </div>
@endsection
