<?php
include 'Modeles/AgenceDAO.php';
$objAgence= new AgenceDAO();
if(!isset($_GET['action']))
    $action = 'consulterLesAgences';
else
    $action = $_GET['action'];

switch($action)
{
	case 'consulterLesAgences':
	{  
		$lesAgences = $objAgence->getLesAgences();	
	
                include("vues/v_consulterLesAgences.php");
		
		$message = "Netcar comporte ". count($lesAgences). " agences pour être au plus proche de vous.";
		$stylePresentation = "text-success";
		break;
        }        
        
}


