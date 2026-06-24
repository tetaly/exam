@extends('layouts.app')

@section('title', 'Ajouter un département')

@section('content')
    <div class="page-title">
        <h1>Ajouter un département</h1>
    </div>

    <div class="card form-card">
        <form action="{{ route('departments.store') }}" method="POST">
            @csrf
            @include('departments._form', ['buttonText' => 'Enregistrer'])
        </form>
    </div>
@endsection
