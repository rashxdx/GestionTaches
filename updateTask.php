<?php
require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Méthode non autorisée"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["message" => "Données invalides"]);
    exit;
}

// Vérifier les types des données
if (
    !isset($data['id'], $data['titre'], $data['categorie'], $data['priorite'], $data['date_echeance'], $data['terminee']) ||
    !is_string($data['titre']) ||
    !is_string($data['categorie']) ||
    !is_string($data['priorite']) ||
    !is_string($data['date_echeance'])
) {
    http_response_code(400);
    echo json_encode(["message" => "Données invalides"]);
    exit;
}

$id = filter_var($data['id'], FILTER_VALIDATE_INT);
$titre = trim($data['titre']);
$categorie = trim($data['categorie']);
$priorite = trim($data['priorite']);
$date = $data['date_echeance'];
$terminee = $data['terminee'];

// Vérifier les champs obligatoires
if (!$id || $id <= 0 || $titre === '' || $categorie === '' || $priorite === '' || $date === '') {
    http_response_code(400);
    echo json_encode(["message" => "Champs invalides"]);
    exit;
}

// Vérifier les catégories
$categoriesAutorisees = ['Travail', 'Personnel', 'Études'];

if (!in_array($categorie, $categoriesAutorisees, true)) {
    http_response_code(400);
    echo json_encode(["message" => "Catégorie invalide"]);
    exit;
}

// Vérifier les priorités
$prioritesAutorisees = ['basse', 'moyenne', 'haute'];

if (!in_array($priorite, $prioritesAutorisees, true)) {
    http_response_code(400);
    echo json_encode(["message" => "Priorité invalide"]);
    exit;
}

// Vérifier la date
$dateObjet = DateTime::createFromFormat('!Y-m-d', $date);

if (!$dateObjet || $dateObjet->format('Y-m-d') !== $date) {
    http_response_code(400);
    echo json_encode(["message" => "Date invalide"]);
    exit;
}

// Vérifier le statut
if (!in_array($terminee, [0, 1, '0', '1', true, false], true)) {
    http_response_code(400);
    echo json_encode(["message" => "Statut invalide"]);
    exit;
}

$terminee = (int) $terminee;

// Modifier la tâche
try {
    $sql = "UPDATE taches
            SET titre = ?, categorie = ?, priorite = ?,
                date_echeance = ?, terminee = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titre, $categorie, $priorite, $date, $terminee, $id]);

    echo json_encode(["message" => "Tâche modifiée avec succès"]);

} catch (PDOException $e) {
    error_log("Erreur modification tâche : " . $e->getMessage());

    http_response_code(500);
    echo json_encode(["message" => "Erreur lors de la modification de la tâche"]);
}
?>