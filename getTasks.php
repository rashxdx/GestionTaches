<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["message" => "Méthode non autorisée"]);
    exit;
}

// Récupérer les tâches
try {
    $sql = "SELECT * FROM taches ORDER BY id DESC";
    $stmt = $pdo->query($sql);

    $taches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($taches);

} catch (PDOException $e) {
    error_log("Erreur récupération des tâches : " . $e->getMessage());

    http_response_code(500);
    echo json_encode(["message" => "Erreur lors de la récupération des tâches"]);
}
?>