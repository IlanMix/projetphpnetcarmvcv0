<?php
include 'Modeles/LocationDAO.php';
$objLocation = new LocationDAO();

if (!isset($_GET['action']))
    $action = 'consulterLesLocations';
else
    $action = $_GET['action'];

switch ($action)
{
    case 'consulterLesLocations':
    {
        $lesLocations = $objLocation->getLesLocations();
        include("Vues/v_consulterLesLocations.php");
        $message = count($lesLocations) . " location(s) effectuée(s) à ce jour.";
        $stylePresentation = "text-success";
        break;
    }

}
?>