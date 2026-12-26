@extends('layouts.app')

@section('content')

<div class="container">

    <div class="page-header">
        <div>
            <h1>QR Code de la séance</h1>
            <p>Les étudiants peuvent scanner ce code pour enregistrer leur présence.</p>
        </div>
    </div>

    <div class="form-container">

        <h3>Informations de la séance</h3>

        <p>
            <strong>Groupe :</strong>
            {{ $session->groupModule->group->name }}
        </p>

        <p>
            <strong>Module :</strong>
            {{ $session->groupModule->module->name }}
        </p>

        <div class="qr-container">
            {!! $qrCode !!}
        </div>

        <p class="qr-instruction">
            Présentez ce QR Code aux étudiants pour enregistrer leur présence.
        </p>

        <a href="{{ route('professor.dashboard') }}" class="btn-secondary">
            Retour au dashboard
        </a>

    </div>

</div>

@endsection