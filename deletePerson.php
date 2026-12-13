<?php
#Ici on utilise session_start() (vu dans le slide 125)
session_start();
#Ici on utilise la recuperation des valeures avec _POST(vu dans le slide 92)
$id = $_POST['id'];

#Ici on utilise l'initialisation des variables (vu dans le slide 60)
$i = 1;
$newPersons = array();

#Ici on utilise une boucle foreach (vu dans le slide 69)
foreach ($_SESSION['persons'] as $person) {
  if ($id != $i) {
    $newPersons[] = $person;
  }
  $i++;
}

$_SESSION['persons'] = $newPersons;

#Ici on utilise header (vu dans le slide 8 du tp)
header('Location:index.php');
?>