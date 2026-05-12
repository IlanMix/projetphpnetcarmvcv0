<!DOCTYPE html> 
<html> 
<head> 
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" /> 

<title>NETCAR</title> 
<!--
<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
-->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-+0n0xVW2eSR5OomGNYDnhzAbDsOXxcvSN1TPprVMTNDbiYZCxYbOOl7+AMvyTG2x" crossorigin="anonymous">

<link href="/css/netcar.css" rel="stylesheet" type="text/css">

<link href="https://fonts.googleapis.com/css?family=Roboto:400,700" rel="stylesheet">

</head>
<body>

<div id="blocPage">   	<!-- à ajouter  : document entier-->
	<header>			<!-- à ajouter  : en-tête-->
		<div id="entete" class="h1"> 
			<div> <img id="icone" src="./images/netCar_icone.jpg" alt="NetCar_icone" /> </div>
			<div> NETCAR - La location de véhicules adaptée à <span class="text-success"> VOS </span> besoins </div>
		</div>
		<div id="version" class="text-success"> 
			<div> <img src="images/netCar_epingle.png" alt="NetCar_epingle" /> </div>
			<div> Version : V1 - site initial + personnalisation de la vue externe </div>
		</div> 
			
	</header>  
	
	<section>   
	<div id="leMenu">
	    <nav class="">   
                <ul>  
                    <li><a href="index.php"> Revenir à l'accueil </a></li>
                    <li><a href="index.php?controleur=gestionAgence&action=consulterLesAgences">Consulter nos agences</a></li>
					<li><a href="index.php?controleur=gestionLocation&action=consulterLesLocations">Consulter les locations</a></li>
                </ul>
            </nav>		
	</div>
	<!-- contenu de droite définie dans les vues id="contenu"-->
	
	
