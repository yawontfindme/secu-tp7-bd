<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Modifier</h2>
    <form action="updatePerson.php" method="POST">
        <p><label for="form_id">id :</label>
           <input type="number" name="valId" id="form_id" required></p>
        <p><label for="form_nom">Nom :</label>
           <input type="text" name="valNom" id="form_nom" maxlength="20" required></p>
        <p><label for="form_prenom">Prénom :</label>
           <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required></p>
        <p><label for="form_points">Points :</label>
           <input type="number" step="any" name="valPoints" id="form_points" required></p>
        <button type="submit" class="btn btn-update">Edit</button>
        <a class="btn btn-cancel" href="index.php">Annuler</a>
    </form>
</div>
</body>
</html>
