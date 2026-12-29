<?php 
try {
    $pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

$stmt = $pdo->query("SELECT l.client, l.prix_total,v.modele FROM locations l JOIN velos v ON l.velo_id =v.id;");
$locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

 <!DOCTYPE html>
 <html lang="fr">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>5.php</title>
 </head>
 <body>
    <table border="1">
        <tr>
            <th>client </th>
            <th>Modèle</th>
            <th>Prix total </th>
        </tr>
        <?php foreach ($locations as $location) { ?>
            <tr>
                <td><?= htmlspecialchars($location["client"]) ?></td>
                <td><?= htmlspecialchars($location["modele"]) ?></td>
                <td><?= htmlspecialchars($location["prix_total"] / 100) ?> MAD</td>
            </tr>
        <?php } ?>
    </table>
    
 </body>
 </html>