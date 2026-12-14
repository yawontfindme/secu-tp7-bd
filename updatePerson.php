<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formUpdate.php");
    exit;
}

$id     = $_POST["valId"] ?? "";
$nom    = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

if (!ctype_digit((string)$id) || $nom === "" || $prenom === "" || !is_numeric($points)) {
    die("Donnees invalides. <a href='formUpdate.php'>Retour</a>");
}
$id = (int) $id;
$points = (float) $points;

$stmt = $conn->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
$stmt->bind_param("ssdi", $nom, $prenom, $points, $id);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;

?>