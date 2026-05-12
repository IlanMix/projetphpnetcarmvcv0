<?php
//permet de conserver durablement des informations d'une page à l'autre, tant que la session n'est pas terminée
session_start();

//import de la classe permettant de faire la connexion à la base de données avec PDO
require_once("Modeles/ConnexionBD.php");

//import des instructions permettant de construire le bandeau d'en-tête
include("Vues/v_layout_entete.php") ;

//aiguillage vers les sous-contrôleurs

if (!isset($_GET['controleur'])) {
    $controleur = 'accueil';
    $stylePresentation = "";
    $message = "";
} 
else {
    $controleur = $_GET['controleur'];
}

switch($controleur)
{
	case 'accueil':
		{ include("vues/v_accueil.html");
		  break;
		}
		
	case 'gestionAgence' :
		{ include("controleurs/c_gestionAgence.php");
		  break;
		}   
		    
	case 'gestionLocation' :
		{ include("controleurs/c_gestionLocation.php");
			break;
		} 
}


//import des instructions permettant de construire le pied de page
include("vues/v_layout_pied.php") ;
?>