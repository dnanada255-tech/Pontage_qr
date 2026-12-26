<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un professeur</title>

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

        input:focus {
            outline: none;
            border-color: #203F63;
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