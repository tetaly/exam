@extends('layouts.app')

@section('title', 'Modifier un département')

@section('content')
    <div class="page-title">
        <h1>Modifier le département</h1>
    </div>

    <div class="card form-card">
        <form action="{{ route('departments.update', $department) }}" method="POST">
            @csrf
            @method('PUT')
            @include('departments._form', ['buttonText' => 'Mettre à jour'])
        </form>
    </div>
@endsection
