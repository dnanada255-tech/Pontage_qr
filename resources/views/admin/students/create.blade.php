
@extends('layouts.app')

@section('content')

<div class="container students-page">

    <div class="page-header">
        <div>
            <h1>Ajouter un étudiant</h1>
            <p>Remplissez les informations du nouvel étudiant.</p>
        </div>
    </div>

    <div class="form-card">

        <form action="{{ route('admin.students.store') }}" method="POST">

            @csrf

            <div class="form-group">
                <label for="name">Nom complet :</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}" required>

                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}" required>

                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required>

                @error('password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="group_id">Groupe :</label>

                <select name="group_id" id="group_id" required>
                    <option value="">-- Choisir un groupe --</option>

                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}"
                            {{ old('group_id') == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>

                @error('group_id')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    Ajouter l'étudiant
                </button>

                <a href="{{ route('admin.students.index') }}" class="btn-secondary">
                    Annuler
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
