<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Supprimer</h2>
    <form action="deletePerson.php" method="POST">
        <p><label for="form_id">id :</label>
           <input type="number" name="valId" id="form_id" required></p>
        <button type="submit" class="btn btn-delete">Supprimer</button>
        <a class="btn btn-cancel" href="index.php">Annuler</a>
    </form>
</div>
</body>
</html>
