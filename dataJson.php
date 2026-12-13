<?php
#Ici on utilise session_start() (vu dans le slide 125)
session_start();

#Ici on utilise la recuperation des valeures avec _POST(vu dans le slide 92)
$persons = $_SESSION['persons'];
#Ici on utilise l'initialisation des variables (vu dans le slide 60)
$points = 0;
$lignes = 0;

#Ici on utilise une boucle foreach (vu dans le slide 69)
foreach ($persons as $person) {
  $lignes++;
  $points = $points + (int)$person['points'];
}

#Ici on utilise un json_encode (vu dans le slide 131)
echo json_encode(array(
  "data" => $persons,
  "lignes" => $lignes,
  "points" => $points
))
?>
<br>
<a href="index.php" ><button style="background: #2c67e6; border-radius: 0px; color: white; font-weight: bold; padding: 6px; border: none; font-size: 15px;">Retour</button></a>

