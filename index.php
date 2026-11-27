<?php
    

    if ($_GET["page"] == "accueil") {
        include "pages/accueil.php";
    }
    elseif ($_GET["page"] == "jeu") {
        include "pages/jeu.php";
    }
    elseif ($_GET["page"] == "hypo") {
        include "pages/hypo.php";
    }
    elseif ($_GET["page"] == "fin") {
        include "pages/fin.php";
    }
    else {
        include "pages/accueil.php";
    }


    $bdd_fichier = 'cluedo.db';		//Fichier de la base de données
	
	

	$sqlite = new SQLite3($bdd_fichier);		//On ouvre le fichier de la base de données



    



    $sqlite -> close();	
    ?>