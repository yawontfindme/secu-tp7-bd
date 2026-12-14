<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formAdd.php");
    exit;
}

$nom    = trim($_POST["valNom"] ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = $_POST["valPoints"] ?? "";

if ($nom === "" || $prenom === "" || !is_numeric($points)) {
    die("Donnees invalides. <a href='formAdd.php'>Retour</a>");
}
$points = (float) $points;

$res = $conn->query("SELECT COALESCE(MAX(id), 0) + 1 AS next_id FROM person");
$id  = (int) $res->fetch_assoc()["next_id"];

$stmt = $conn->prepare("INSERT INTO person (id, nom, prenom, points) VALUES (?, ?, ?, ?)");
$stmt->bind_param("issd", $id, $nom, $prenom, $points);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>