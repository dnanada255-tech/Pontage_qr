<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle séance</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            margin: 0;
            padding: 30px;
            color: #222;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid #DCE2EA;
        }

        h1 {
            color: #203F63;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #DCE2EA;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        button {
            background: #203F63;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #172F4A;
        }

        .back {
            display: inline-block;
            margin-left: 10px;
            color: #203F63;
            text-decoration: none;
        }

        .error {
            color: #b91c1c;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Créer une nouvelle séance</h1>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($affectations->isEmpty())
        <p>Aucune affectation disponible. Veuillez contacter l'administrateur.</p>
    @else
        <form method="POST" action="{{ route('seances.store') }}">
            @csrf

            <label for="group_module_id">Choisir le groupe et le module :</label>

            <select name="group_module_id" id="group_module_id" required>
                <option value="">-- Sélectionner --</option>

                @foreach($affectations as $affectation)
                    <option value="{{ $affectation->id }}"
                        {{ old('group_module_id') == $affectation->id ? 'selected' : '' }}>
                        {{ $affectation->groupe->name }} - {{ $affectation->module->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Créer la séance</button>

            <a href="{{ route('seances.index') }}" class="back">
                Retour
            </a>
        </form>
    @endif

</div>

</body>
</html>