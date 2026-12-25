@extends('layouts.app')

@section('content')

<div class="container">

    <div class="page-header">
        <div>
            <h1>Ajouter un groupe</h1>
            <p>Remplissez les informations du nouveau groupe.</p>
        </div>
    </div>

    <div class="form-container">

        <form action="{{ route('admin.groups.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nom du groupe</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Exemple : GRS"
                    required
                >

                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary">
                Ajouter le groupe
            </button>

            <a href="{{ route('admin.groups.index') }}" class="btn-secondary">
                Annuler
            </a>

        </form>

    </div>

</div>

@endsection