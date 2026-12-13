<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!--Ici on utilise les variables superglobales _POST(vu dans le slide 91)-->
    <form action="addPerson.php" method="POST">
        <div class="form_group">
            <label class="form_label"> Nom :</label>
            <input type="text" id="form_nom" class="form_field" name="nom"/>
        </div>
        <div class="form_group">
            <label class="form_label"> Prénom :</label>
            <input type="text" id="form_prenom" class="form_field" name="prenom"/>
        </div>
        <div class="form_group" style="margin-bottom: 5px">
            <label class="form_label"> Points :</label>
            <input type="text" id="form_points" class="form_field" name="points"/>
        </div>
        <!--Ici on utilise le type submit (vu dans le slide 91)-->
        <button type="submit" style="background: #2c67e6; border-radius: 0px; color: white; font-weight: bold; padding: 6px; border: none; font-size: 15px;"> Ajouter </button>
        <a href="index.php">
            <button type="button" style="background: #2c67e6; border-radius: 0px;color: white; font-weight: bold; padding: 6px; border: none; font-size: 15px;">Annuler</button>
        </a>
    </form>
</body>
</html>