 <?php 
            #Ici on utilise session_start() (vu dans le slide 125)
            session_start();
            #Ici on utilise un tableau associatif (vu dans le slide 64)
            if(count($_SESSION) == 0){
            $persons =array(
                array("nom" =>"nom1" , "prenom" => "prenom1" , "points" =>5),
                array("nom" =>"nom2" , "prenom" => "prenom2" , "points" =>10),
                array("nom" =>"nom3" , "prenom" => "prenom3" , "points" =>15)
            );
            #Ici on utilise le stockage de persons dans la session (vu dans le slide 125)
            $_SESSION['persons'] = $persons ;
            }
            $persons = $_SESSION['persons'];
            #Ici on utilise la fonction count (vu dans le slide 65)
            $nblignes = count($persons);
            #Ici on utilise l'initialisation des variables (vu dans le slide 60)
            $totalpoints = 0 ;
            #Ici on utilise une boucle foreach (vu dans le slide 69)
            foreach($persons as $person){
                $totalpoints = $totalpoints + (int) $person['points'];
            }
            ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>php 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
        <div id="table_container">
        <table>
            <tr id="ligne1">
                <td class="col_number">N</td>
                <td class="col_text">Nom</td>
                <td class="col_text">Prenom</td>
                <td class="col_number">Points</td>
            </tr>
            
            <?php
            #Ici on utilise l'initialisation des variables (vu dans le slide 60)
            $i =1;
            #Ici on utilise une boucle foreach (vu dans le slide 69)
            foreach($_SESSION['persons'] as $person){
                #Ici on utilise echo (vu dans le slide 61) ?>
                <tr>
                    <td><?php echo $i ; ?></td>
                    <td><?php echo $person['nom'] ; ?></td>
                    <td><?php echo $person['prenom'] ; ?></td>
                    <td><?php echo $person['points'] ; ?></td>
                </tr>
            <?php
                $i++ ; }
            ?>

        </table>
        <div id="container_summary" style="background-color: rgb(218, 218, 218); width: 50%;">
            <p id="p1" style="margin-left: 10px; margin-right: auto;"> <?php 
             #Ici on utilise echo (vu dans le slide 61)
             echo $nblignes?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3" style="margin-right: 10px">Totale point(s)= <?php 
            #Ici on utilise echo (vu dans le slide 61)
            echo $totalpoints ?></p>
        </div>
        <div id="container_btn">

            <a href="dataJson.php"><button  class="btn-consol">Console Tableau</button></a>
            <a href="formDelete.php"><button class="btn-del">Supprimer</button></a>
            <a href="formAdd.php"><button  class="btn-add">Ajouter</button></a>
        </div>
        </div>
</body>
</html>