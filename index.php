<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Page de connexion</title>
</head>
<body>
    <div id="form-connexion">
        <h1>Connexion</h1>
        <form action="bienvenue.php" method="post">
            <label for="nom">Nom d'utilisateur</label>
            <input type="text" name="nom" required>
            <label for="mdp">Mot de passe</label>
            <input type="password" name="mdp" required>
            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>