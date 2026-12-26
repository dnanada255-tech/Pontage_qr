<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle affectation</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            padding: 30px;
            color: #222222;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #203F63;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
        }

        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #DCE2EA;
            border-radius: 5px;
        }

        button, .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background: #203F63;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover, .back:hover {
            background: #172F4A;
        }

        .error {
            color: #b91c1c;
            font-size: 14px;
            margin-top: 5px;
        }

        .alert {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Nouvelle affectation</h2>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    <form action="{{ route('affectations.store') }}" method="POST">
        @csrf

        <label>Groupe :</label>
        <select name="group_id">
            <option value="">-- Choisir un groupe --</option>
            @foreach($groupes as $groupe)
                <option value="{{ $groupe->id }}" {{ old('group_id') == $groupe->id ? 'selected' : '' }}>
                    {{ $groupe->name }}
                </option>
            @endforeach
        </select>
        @error('group_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Module :</label>
        <select name="module_id">
            <option value="">-- Choisir un module --</option>
            @foreach($modules as $module)
                <option value="{{ $module->id }}" {{ old('module_id') == $module->id ? 'selected' : '' }}>
                    {{ $module->name }}
                </option>
            @endforeach
        </select>
        @error('module_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Professeur :</label>
        <select name="professor_id">
            <option value="">-- Choisir un professeur --</option>
            @foreach($professeurs as $professeur)
                <option value="{{ $professeur->id }}" {{ old('professor_id') == $professeur->id ? 'selected' : '' }}>
                    {{ $professeur->name }}
                </option>
            @endforeach
        </select>
        @error('professor_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Enregistrer l'affectation</button>

        <a href="{{ route('affectations.index') }}" class="back">Retour</a>
    </form>

</div>

</body>
</html>