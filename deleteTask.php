<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Méthode non autorisée"]);
    exit;
}

// Récupérer les données envoyées
$data = json_decode(file_get_contents("php://input"), true);

// Vérifier les données reçues
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["message" => "Données invalides"]);
    exit;
}

// Vérifier l'identifiant
$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    echo json_encode(["message" => "Identifiant invalide"]);
    exit;
}

// Supprimer la tâche
try {
    $sql = "DELETE FROM taches WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(["message" => "Tâche introuvable"]);
        exit;
    }

    echo json_encode(["message" => "Tâche supprimée avec succès"]);

} catch (PDOException $e) {
    error_log("Erreur suppression tâche : " . $e->getMessage());

    http_response_code(500);
    echo json_encode(["message" => "Erreur lors de la suppression"]);
}
?>