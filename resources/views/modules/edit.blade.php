<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un module</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            padding: 30px;
        }

        .container {
            width: 450px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            color: #203F63;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #DCE2EA;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button, a {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            color: white;
            background: #203F63;
        }

        .error {
            color: #B91C1C;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Modifier un module</h1>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('modules.update', $module->id) }}">
        @csrf
        @method('PUT')

        <label>Nom du module</label>

        <input type="text"
               name="name"
               value="{{ old('name', $module->name) }}"
               required>

        <button type="submit">Enregistrer</button>

        <a href="{{ route('modules.index') }}">Retour</a>
    </form>

</div>

</body>
</html>