<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un professeur</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            padding: 30px;
        }

        h1 {
            color: #203F63;
            text-align: center;
        }

        form {
            width: 380px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border: 1px solid #DCE2EA;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #DCE2EA;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #203F63;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #172F4A;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #203F63;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <h1>Modifier un professeur</h1>

    <form method="POST" action="{{ route('professeurs.update', $professeur->id) }}">
        @csrf
        @method('PUT')

        <input type="text" name="name"
               value="{{ old('name', $professeur->name) }}"
               placeholder="Nom complet" required>

        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <input type="email" name="email"
               value="{{ old('email', $professeur->email) }}"
               placeholder="Adresse email" required>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <input type="password" name="password"
               placeholder="Nouveau mot de passe (facultatif)">

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Enregistrer les modifications</button>

        <a href="{{ route('professeurs.index') }}">Retour à la liste</a>
    </form>

</body>
</html>