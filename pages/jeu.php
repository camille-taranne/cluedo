<!DOCTYPE html>

<html lang="fr">
    
    <head>
        <link rel="stylesheet" href="../styles/style.css">
        <meta chargeset="UTF-8">
        <title>JEU</title>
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
    
    
        if ($_GET["piece"] == "hall") {
        echo "<img src=\"../img/hall.png\" alt=\"hall\" >";
        }
        if ($_GET["piece"] == "salon") {
        echo "<img src=\"../img/salon.png\" alt=\"salon\" >";
        }
        if ($_GET["piece"] == "biblio") {
        echo "<img src=\"../img/biblio.png\" alt=\"biblio\" >";
        }
        if ($_GET["piece"] == "billard") {
        echo "<img src=\"../img/billard.png\" alt=\"billard\" >";
        }
        if ($_GET["piece"] == "bureau") {
        echo "<img src=\"../img/bureau.png\" alt=\"bureau\" >";
        }
        if ($_GET["piece"] == "veranda") {
        echo "<img src=\"../img/veranda.png\" alt=\"veranda\" >";
        }
        if ($_GET["piece"] == "cuisine") {
        echo "<img src=\"../img/cuisine.png\" alt=\"cuisine\" >";
        }
        if ($_GET["piece"] == "manger") {
        echo "<img src=\"../img/manger.png\" alt=\"manger\" >";
        }
        var_dump($piece);

        $bdd_fichier = 'cluedo.db';		//Fichier de la base de données
        

	    $sqlite = new SQLite3($bdd_fichier);		//On ouvre le fichier de la base de données
	
	/* Instruction SQL pour récupérer la liste des pieces adjacentes à la pièce paramétrée */
	    $sql = 'SELECT adj.id_piece, adj.nom_piece ';
	    $sql .= 'FROM pieces INNER JOIN portes ON portes.id_piece1=pieces.id_piece OR portes.id_piece2=pieces.id_piece ';
	    $sql .= 'INNER JOIN pieces AS adj ON portes.id_piece1=adj.id_piece OR portes.id_piece2=adj.id_piece ';
	    $sql .= 'WHERE adj.id_piece!=pieces.id_piece AND pieces.nom_piece LIKE :piece ;';


	
	
	/* Préparation de la requete et de ses paramètres */
	    $requete = $sqlite -> prepare($sql);	
        if ($requete === false) {
    // Affiche l'erreur exacte retournée par SQLite
        die("Erreur SQL : " . $sqlite->lastErrorMsg());
        }
        var_dump($requete);
    
	    $requete -> bindValue(':piece', $piece, SQLITE3_TEXT);
	
	    $result = $requete -> execute();	//Execution de la requête et récupération du résultat


	/* On génère et on affiche notre page HTML avec la liste de nos films */
	    echo "<!DOCTYPE html>\n";		//On demande un saut de ligne avec \n, seulement avec " et pas '
	    echo "<html lang=\"fr\"><head><meta charset=\"UTF-8\">\n";	//Avec " on est obligé d'échapper les " a afficher avec \
	    echo "<title>Pièces adjacentes à $piece</title>\n";
	    echo "</head>\n";
	
	    echo "<body>\n";
	    echo "<h1>Pièces adjacentes à $piece</h1>\n";
	    echo "<ul>";
	
	    while($adj = $result -> fetchArray(SQLITE3_ASSOC)) {
		    echo '<li>'.$adj['nom_piece']." (id : {$adj['id_piece']})</li>";
	    }

	    echo "</ul>";
	    echo "</body>\n";
	    echo "</html>\n";
	
	
	    $sqlite -> close();	
    
    
        ?>
        <nav>
            <a href="../index.php?page=hypo">Hypothèse</a>
        </nav>
    </body>
</html>