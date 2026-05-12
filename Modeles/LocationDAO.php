<?php
class LocationDAO extends ConnexionBD
{   

    public function getLesLocations()
    {
        $req = "select codelocation, codeclient from location";
        
        // $this: représente l'objet Agence dans lequel on est
        // getConnexion() est la fonction qui retourne la propriété $connexion
        
        $resultatDeLaRequete = $this->getConnexion()->query($req);

	$tableauDesLignesResultat = $resultatDeLaRequete->fetchAll();
	return $tableauDesLignesResultat;    
    }
}

?>
