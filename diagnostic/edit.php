<?php 
try {
    $pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
$id= filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
if (!$id) {
    die("id incorrect");
}
$stmt = $pdo->prepare("SELECT prix_jour FROM velos WHERE id = ?");
$stmt->execute([$id]);
$velo = $stmt->fetch(PDO::FETCH_ASSOC);
if($velo === false) {
    die("velo intouvable");
}
$errors =[];
if($_SERVER["REQUEST_METHOD"]== "POST"){
    $prix=filter_var($_POST["prix_jour"] ??"", FILTER_VALIDATE_INT);
    if(!$prix || $prix <= 0) {
        $errors["prix"] = "Le prix doit être un entier positif (en centimes)";
    }else{
        $sql="UPDATE velos SET prix_jour = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql) ;
        $stmt-> execute([$prix , $id]);
        header("Location: 5.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit</title>
</head>
<body>
    <?php foreach ($errors as $error) { ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php } ?>
    <form method="post">
        <input type="text" name="prix_jour" value="<?= htmlspecialchars($velo["prix_jour"]) ?>">
        <button type="submit">Modifier</button>
    </form>
</body>
</html>
