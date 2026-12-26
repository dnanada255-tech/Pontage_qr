<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un module</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #F4F5F9;
            margin: 0;
            padding: 40px;
            color: #222222;
        }

        .container {
            width: 400px;
            margin: auto;
            background: white;
            padding: 30px;
            border: 1px solid #DCE2EA;
            border-radius: 8px;
        }

        h2 {
            color: #203F63;
            text-align: center;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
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
    </style>
</head>
<body>

<div class="container">
    <h2>Ajouter un module</h2>

    <form action="{{ route('modules.store') }}" method="POST">
        @csrf

        <input type="text" name="name" placeholder="Nom du module" required>

        <button type="submit">Ajouter</button>
    </form>

    <a href="{{ route('modules.index') }}">Retour à la liste</a>
</div>

</body>
</html>