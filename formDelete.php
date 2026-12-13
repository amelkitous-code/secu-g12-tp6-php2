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
    <form action="deletePerson.php" method="POST">
        <div class="form_group" style="margin-bottom: 5px">
            <label class="form_label"> Nom :</label>
            <input type="text" id="form_id" class="form_field" name="id"/>
        </div>
        <!--Ici on utilise le type submit (vu dans le slide 91)-->
        <button type="submit" style="background: #2c67e6; border-radius: 0px; color: white; font-weight: bold; padding: 6px; border: none; font-size: 15px;"> Supprimer </button>
        <a href="index.php">
            <button type="button" style="background: #2c67e6; border-radius: 0px; color: white; font-weight: bold; padding: 6px; border: none; font-size: 15px;">Annuler</button>
        </a>
    </form>
</body>
</html>