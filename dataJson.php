<?php
require "db.php";

$result = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");
$data = [];
while ($row = $result->fetch_assoc()) {
    $row["id"] = (int) $row["id"];         
    $row["points"] = (float) $row["points"]; 
    $data[] = $row;
}
$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Console Tableau (JSON)</h2>
    <pre id="json"><?= htmlspecialchars($json) ?></pre>
    <div class="buttons">
        <a class="btn btn-cancel" href="index.php">Retour</a>
    </div>
</div>
<script>
    console.table(<?= json_encode($data, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?>);
</script>
</body>
</html>
