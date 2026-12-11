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

    $repondu ='';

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



// Définir la requête
    $query = "SELECT nom_arme FROM armes";

// Exécuter la requête et récupérer les résultats
    $stmt = $pdo->prepare($query);
    $resultat = $stmt->execute();

// Initialiser un tableau
    $listeA = [];

// Boucle sur chaque ligne
    while ($row = $resultat->fetchArray(SQLITE3_ASSOC)) {
        $listeA[] = $row; // Ajoute la ligne au tableau
    }
    
    
    echo"<form method='post' action=''>";
        /* select coupable */
        echo "<label for='coupable'> choissisez le coupable</label>";
        echo "<select id='coupable' name='coupable' required>";
            foreach ($listeP as $key => $nom) {
                echo "<option value = '<?= $key + 1 ?>'> ". htmlspecialchars($nom['nom_personnage'], ENT_QUOTES, 'UTF-8') ." </option>";
            }
        echo "</select>";

        /* select arme */
        echo "<label for='arme'> choissisez une arme :</label>";
        echo "<select id ='arme' name='arme' required>";
            foreach ($listeA as $key => $nom) {
                echo "<option value = '<?= $key + 1 ?>''> ". htmlspecialchars($nom['nom_arme'], ENT_QUOTES, 'UTF-8') ." </option>";
            }
        echo "</select>";

        /* piece */
    
        echo "<label> dans le/a $piece </label>";

        /* valider*/
        echo "<button type=submit name ='valider'> Valider</button>";
    echo"</form>";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $coupableChoisi = $_POST['coupable'] ?? '';
        $armeChoisie = $_POST['arme'] ?? '';
        $corr = 0;
        $faux = [];

        if ($piece == $repondu){ $corr = -4;}
    
        if ($coupableChoisi == $_SESSION['solution']['personnage']){
            $corr +=1;}
        else{array_push($faux, "le coupable est faux");}

        if ($armeChoisie == $_SESSION['solution']['arme']){
            $corr +=1;}
        else{array_push($faux, "l'arme est fausse");}

        if ($piece == $_SESSION['solution']['piece']){
            $corr +=1;}
        else{array_push($faux, "la piece est fausse");}

        if ($corr == 3){echo "<a href='../index.php?page=fin'>victoire</a> ";}
        elseif ($corr > -1 ) {print($faux[random_int(0, count($faux)-1 )]);}
        else {echo "<label> allez dans une autre salle </label>";}

        $repondu = '';
    }


    
    ?>
        <nav>
            <a href="../index.php?page=jeu">revenir en jeu</a>
        </nav>
    </body>
</html>