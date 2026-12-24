
@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Ajouter un étudiant</h1>

    <form action="{{ route('admin.students.store') }}" method="POST">

        @csrf

        <div>
            <label>Nom complet :</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Email :</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Groupe :</label>

            <select name="group_id" required>
                <option value="">-- Choisir un groupe --</option>

                @foreach ($groups as $group)
                    <option value="{{ $group->id }}"
                        {{ old('group_id') == $group->id ? 'selected' : '' }}>
                        {{ $group->name }}
                    </option>
                @endforeach

            </select>

            @error('group_id')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Ajouter l'étudiant</button>

        <a href="{{ route('admin.students.index') }}">Annuler</a>

    </form>

</div>

@endsection
