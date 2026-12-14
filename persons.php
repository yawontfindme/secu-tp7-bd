<?php
require "db.php";
$result = $conn->query("SELECT * FROM person");
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Persons</title></head>
<body>
<h1>Result:</h1>
<table border="1">
<?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row["id"]) ?></td>
        <td><?= htmlspecialchars($row["nom"]) ?></td>
        <td><?= htmlspecialchars($row["prenom"]) ?></td>
        <td><?= htmlspecialchars(number_format($row["points"], 1, ".", "")) ?></td>
    </tr>
<?php endwhile; ?>
</table>
</body>
</html>
