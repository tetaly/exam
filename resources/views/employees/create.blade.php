@extends('layouts.app')

@section('title', 'Ajouter un employé')

@section('content')
    <div class="page-title">
        <h1>Ajouter un employé</h1>
    </div>

    <div class="card form-card">
        <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('employees._form', ['buttonText' => 'Enregistrer'])
        </form>
    </div>
@endsection
