<?php 
try {
    $pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
if ( $_SERVER["REQUEST_METHOD"] == "POST") {
    $modele = trim($_POST["modele"]);
    $ref = trim($_POST["reference"]);
    $prix = trim($_POST["prix_jour"]);
        $sql= "INSERT INTO velos (modele, reference, prix_jour) VALUE(:modele , :reference , :prix)";
        $stmt = $pdo->prepare($sql) ;
        $stmt-> execute([
            ":modele"=> $modele,
            ":reference"=> $ref,
            ":prix"=> $prix
        ]);
        header("Location: 5.php");
        exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>6.php</title>
</head>
<body>
    <form method="POST" action="">
        <input type="text" name="modele" placeholder="modele">
        <input type="text" name="reference" placeholder="ref">
        <input type="text" name="prix_jour" placeholder="price">
        <button type="submit">save</button>
    </form>
</body>
</html>
