@extends('layouts.app')

@section('content')

<div class="container">

    <div class="page-header">
        <div>
            <h1>Modifier un groupe</h1>
            <p>Modifiez le nom du groupe.</p>
        </div>
    </div>

    <div class="form-container">

        <form action="{{ route('admin.groups.update', $group->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nom du groupe</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $group->name) }}"
                    required
                >

                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary">
                Enregistrer les modifications
            </button>

            <a href="{{ route('admin.groups.index') }}" class="btn-secondary">
                Annuler
            </a>

        </form>

    </div>

</div>

@endsection