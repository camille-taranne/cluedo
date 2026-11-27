<!DOCTYPE html>
<html lang="fr">
    <head>
        <link rel="stylesheet" href="../styles/style.css">
        <meta chargeset="UTF-8">
        <title>HYPOTHESE</title>
    </head>
    <body>
    <?php
    session_start();    //OBLIGATOIRE pour utiliser la variable $_SESSION


    /* Si la solution stockée dans $_SESSION n'existe pas, alors aucune solution n'a été générée */
    if(!isset($_SESSION['solution'])) {
            $_SESSION['solution']['piece'] = rand(1, 8);
            $_SESSION['solution']['personnage'] = rand(1, 6);
            $_SESSION['solution']['arme'] = rand(1, 6);
    }


    /* Pièce actuelle */
    if(isset($_GET['piece'])) $piece = $_GET['piece'];
    else $piece = "hall";



    ?>
        <nav>
            <a href="../index.php?page=jeu">revenir en jeu</a>
        </nav>
    </body>
</html>