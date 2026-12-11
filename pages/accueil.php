<!DOCTYPE html>

<html lang="fr">
    
    <head>
        <link rel="stylesheet" href="../styles/style.css">
        <meta chargeset="UTF-8">
        <title>ACCUEIL</title>
    </head>
    <body>
        <h1>Bienvenue au manoir</h1>
        <h2>traversez les salles et emmetez vos hypotheses jusqu'à ce que vous trouvez le tueur, son arme, et où il l'a fait</h2>

        <?php

        $pdo = new SQLite3('cluedo.db');

// Définir la requête
        $query = "SELECT nom_personnage FROM personnages";

// Exécuter la requête et récupérer les résultats
        $stmt = $pdo->prepare($query);
        $resultat = $stmt->execute();

// Initialiser un tableau
        $listeP = []; // Tableau pour stocker les lignes


        while ($row = $resultat->fetchArray(SQLITE3_ASSOC)) {
            $listeP[] = $row; // Ajoute la ligne au tableau
        }

        echo"<form method='post' action=''>";
        
            echo "<label for='joueur'> choissisez votre personnage (iel peut être coupable)</label>";
            echo "<select id='joueur' name='joueur' required>";
                foreach ($listeP as $key => $nom) {
                    echo "<option value = '<?= $key + 1 ?>'> ". htmlspecialchars($nom['nom_personnage'], ENT_QUOTES, 'UTF-8') ." </option>";
                }
            echo "</select>";

        /* valider*/
            echo "<button type=submit name ='valider'> Valider</button>";
        echo"</form>";
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $joueur = $_POST['joueur'] ?? '';}


        ?>

        <nav>
            <a href="../index.php?page=jeu">Jouer</a>
        </nav>
    </body>
    