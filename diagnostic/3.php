<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3.php</title>
</head>
<body>
    <form method="post" action="">
        <input type="text" name="nom" placeholder="ur name">
        <button type="submit">Envoyer</button>
    </form>
    <?php 
        if($_SERVER ['REQUEST_METHOD'] == "POST"){
            $nom = $_POST["nom"] ?? '';
            echo "Bonjour ". htmlspecialchars($nom);
        }
    ?>
</body>
</html>