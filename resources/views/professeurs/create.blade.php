<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un professeur</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #FCE7F3;
            padding: 30px;
        }

        h1 {
            color: #831843;
            text-align: center;
        }

        form {
            width: 380px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border: 1px solid #C21870;
            border-radius: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #831843;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1>Ajouter un professeur</h1>

<form method="POST" action="{{ route('professeurs.store') }}">
    @csrf

    <input type="text" name="name"
           placeholder="Nom complet" required>

    <input type="email" name="email"
           placeholder="Adresse email" required>

    <input type="password" name="password"
           placeholder="Mot de passe" required>

    <button type="submit">Ajouter</button>
</form>
</body>
</html>