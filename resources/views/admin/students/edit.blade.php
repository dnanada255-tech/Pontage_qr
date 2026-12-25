
@extends('layouts.app')

@section('content')

<div class="container students-page">

    <div class="page-header">
        <div>
            <h1>Modifier un étudiant</h1>
            <p>Modifiez les informations de l'étudiant.</p>
        </div>
    </div>

    <div class="form-card">

        <form action="{{ route('admin.students.update', $student->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nom complet :</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name', $student->name) }}" required>

                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email', $student->email) }}" required>

                @error('email')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Nouveau mot de passe :</label>
                <input type="password" id="password" name="password">

                <small>Laissez vide si vous ne souhaitez pas changer le mot de passe.</small>

                @error('password')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="group_id">Groupe :</label>

                <select name="group_id" id="group_id" required>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}"
                            {{ old('group_id', $student->group_id) == $group->id ? 'selected' : '' }}>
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
                    Enregistrer les modifications
                </button>

                <a href="{{ route('admin.students.index') }}" class="btn-secondary">
                    Annuler
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
