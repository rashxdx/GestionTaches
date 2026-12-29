<?php

$host = "localhost";
$dbname = "gestion_taches";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    error_log("Erreur de connexion MySQL : " . $e->getMessage());

    http_response_code(500);
    exit("Une erreur technique est survenue. Veuillez réessayer plus tard.");
}