<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4.php</title>
</head>
<body>
    <form method="post" action="">
        <input type="text" name="prix" placeholder="price">
        <button type="submit">Envoyer</button>
    </form>
    <?php 
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            $result = filter_var($_POST["prix"], FILTER_VALIDATE_INT);
            if($result === false || $result < 1000 || $result > 50000){
                echo "le nombre doit etre entrier entre 1000 et 50000";
            }else{
                echo $result;           
            }
        }
    ?>
</body>
</html>