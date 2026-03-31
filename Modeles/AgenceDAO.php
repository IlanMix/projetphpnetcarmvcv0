<?php
class AgenceDAO extends ConnexionBD
{   
    //cette classe hérite de la propriété $connexion
    // la propriété $connexion contient un objet PDO permettant de se connecter et d'interagir 
    // avec une base de données
    
    // cette classe a accès à l'accesseur getConnexion() qui retourne la propriété $connexion
    // grâce à cet objet $connexion de la classe PDO, la fonction query() sera accessible
    // la fontion query() permet de demander l'exécution d'une requête au SGBD
    
   
    public function getLesAgences()
    {
        $req = "select * from agence";
        
        // $this: représente l'objet Agence dans lequel on est
        // getConnexion() est la fonction qui retourne la propriété $connexion
        
        $resultatDeLaRequete = $this->getConnexion()->query($req);

	$tableauDesLignesResultat = $resultatDeLaRequete->fetchAll();
	return $tableauDesLignesResultat;    
    }
}

?>
