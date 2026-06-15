<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Bienvenue</title>
</head>
<body>
    <div class="autres-div">
        <?php
            session_start();  

            if ($_SERVER["REQUEST_METHOD"] === "POST"){
                $nom = htmlspecialchars(trim($_POST["nom"]));
                $_SESSION["nom"] = $nom;
                $mdp = htmlspecialchars(trim($_POST["mdp"]));
                $_SESSION["mdp"] = $mdp;
            }

            if (isset($_SESSION["nom"])) {
                echo '<h1 class="style_css"> Bienvenue ' . $_SESSION["nom"].'<h1>';
            } else {
                echo "Session vide.";
            }
        ?>
        <a href="deconnexion.php">Se déconnecter</a>
    </div>
</body>
</html>