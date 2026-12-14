<?php
$host = "localhost";
$port = 3306;
$user = "root";
$pass = "";
$dbname = "db_persons";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $dbname, $port);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Erreur de connexion a la base de donnees : " . htmlspecialchars($e->getMessage()));
}
