@extends('layouts.app')

@section('content')
<div class="container">
    <div class="form-container">

        <h1>Résultat du pointage</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('student.dashboard') }}" class="btn-secondary">
            Retour au dashboard
        </a>

    </div>
</div>
@endsection