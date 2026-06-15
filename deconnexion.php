<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déconnexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="autres-div">
        <?php
            session_start();
            session_destroy();
            echo "Vous êtes déconnectés";
        ?>
        <a href="index.php">Se reconnecter</a>
    </div>
</body>
</html>