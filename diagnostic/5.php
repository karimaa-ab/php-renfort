<?php
try {
    // 1. Connexion
    $pdo = new PDO("mysql:host=localhost;dbname=velo_nador;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // 2. Requête
    $stmt = $pdo->query("SELECT modele, prix_jour FROM velos");  
    $velos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!-- 4. Affichage -->
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <body>
    <table border="1">
        <tr>
            <th>Modèle</th>
            <th>Prix</th>
        </tr>
        <?php foreach ($velos as $velo) { ?>
            <tr>
                <td><?= htmlspecialchars($velo["modele"]) ?></td>
                <td><?= htmlspecialchars($velo["prix_jour"] / 100) ?> MAD</td>
            </tr>
        <?php } ?>
    </table>
    
 </body>
 </html>
