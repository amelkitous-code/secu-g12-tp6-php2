<?php 
#Ici on utilise session_start() (vu dans le slide 125)
session_start();
#Ici on utilise la recuperation des valeures avec _POST(vu dans le slide 92)
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$points = (int) $_POST['points'];

$_SESSION['persons'][] = array(
    "nom" => $nom,
    "prenom" => $prenom,
    "points" => $points
);

#Ici on utilise header (vu dans le slide 8 du tp)
header('Location:index.php');
?>