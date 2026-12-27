
@extends('layouts.app')

@section('content')

<style>
    .qr-page {
        max-width: 850px;
        margin: 35px auto;
        padding: 20px;
    }

    .qr-header {
        margin-bottom: 25px;
    }

    .qr-header h1 {
        font-size: 27px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .qr-header p {
        color: #64748b;
        font-size: 14px;
    }

    .qr-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    }

    .qr-info {
        display: flex;
        gap: 15px;
        margin: 22px 0 30px;
    }

    .qr-info-item {
        flex: 1;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
    }

    .qr-info-item span {
        display: block;
        color: #64748b;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .qr-info-item strong {
        color: #1e293b;
        font-size: 16px;
    }

    .qr-code-area {
        text-align: center;
        padding: 25px;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        background: #fafcff;
    }

    .qr-code-area h3 {
        color: #1e293b;
        font-size: 18px;
        margin-bottom: 18px;
    }

    .qr-code-image {
        display: inline-flex;
        background: white;
        padding: 15px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }

    .qr-instruction {
        color: #64748b;
        font-size: 13px;
        margin-top: 18px;
    }

    .qr-footer {
        display: flex;
        justify-content: center;
        margin-top: 25px;
    }

    .qr-back-btn {
        display: inline-block;
        padding: 11px 22px;
        background: #f1f5f9;
        color: #334155;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        transition: 0.2s;
    }

    .qr-back-btn:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    @media (max-width: 600px) {
        .qr-info {
            flex-direction: column;
        }

        .qr-card {
            padding: 20px;
        }
    }
</style>

<div class="qr-page">

    <div class="qr-header">
        <h1>QR Code de la séance</h1>
        <p>Présentez ce code aux étudiants pour enregistrer leur présence.</p>
    </div>

    <div class="qr-card">

        <h3>Informations de la séance</h3>

        <div class="qr-info">

            <div class="qr-info-item">
                <span>Groupe</span>
                <strong>{{ $session->affectation->group->name }}</strong>
            </div>

            <div class="qr-info-item">
                <span>Module</span>
                <strong>{{ $session->affectation->module->name }}</strong>
            </div>

        </div>

        <div class="qr-code-area">

            <h3>Scannez ce QR Code</h3>

            <div class="qr-code-image">
                {!! $qrCode !!}
            </div>

            <p class="qr-instruction">
                Utilisez votre téléphone pour scanner le code
                et confirmer votre présence.
            </p>

        </div>

        <div class="qr-footer">
            <a href="{{ route('seances.index') }}" class="qr-back-btn">
                ← Retour aux séances
            </a>
        </div>

    </div>

</div>

@endsection
