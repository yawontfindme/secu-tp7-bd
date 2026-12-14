<?php
require "db.php";

$result = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

$nbLignes = 0;  
$total = 0;
$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
    $nbLignes++;
    $total += $row["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Persons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Result:</h2>
    <table>
        <thead>
            <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Points</th></tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r["id"]) ?></td>
                <td><?= htmlspecialchars($r["nom"]) ?></td>
                <td><?= htmlspecialchars($r["prenom"]) ?></td>
                <td><?= htmlspecialchars($r["points"] + 0) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <span id="nbLignes"><?= $nbLignes ?> ligne(s)</span>
        <span id="totalPoints">Total point(s)= <?= $total + 0 ?></span>
    </div>

    <div class="buttons">
        <a class="btn btn-console" href="dataJson.php">Console Tableau</a>
        <a class="btn btn-delete" href="formDelete.php">Supprimer</a>
        <a class="btn btn-update" href="formUpdate.php">Modifier</a>
        <a class="btn btn-add" href="formAdd.php">Ajouter</a>
    </div>
</div>
</body>
</html>
