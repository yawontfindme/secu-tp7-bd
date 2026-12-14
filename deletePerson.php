<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formDelete.php");
    exit;
}

$id = $_POST["valId"] ?? "";
if (!ctype_digit((string)$id)) {
    die("Id invalide. <a href='formDelete.php'>Retour</a>");
}
$id = (int) $id;

$stmt = $conn->prepare("DELETE FROM person WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>