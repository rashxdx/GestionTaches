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

// Vérifier le type des données
if (
    !isset($data['titre'], $data['categorie'], $data['priorite'], $data['date_echeance']) ||
    !is_string($data['titre']) ||
    !is_string($data['categorie']) ||
    !is_string($data['priorite']) ||
    !is_string($data['date_echeance'])
) {
    http_response_code(400);
    echo json_encode(["message" => "Données invalides"]);
    exit;
}

$titre = trim($data['titre']);
$categorie = trim($data['categorie']);
$priorite = trim($data['priorite']);
$date = $data['date_echeance'];

// Vérifier les champs obligatoires
if ($titre === '' || $categorie === '' || $priorite === '' || $date === '') {
    http_response_code(400);
    echo json_encode(["message" => "Tous les champs sont obligatoires"]);
    exit;
}

// Vérifier les catégories autorisées
$categoriesAutorisees = ['Travail', 'Personnel', 'Études'];

if (!in_array($categorie, $categoriesAutorisees, true)) {
    http_response_code(400);
    echo json_encode(["message" => "Catégorie invalide"]);
    exit;
}

// Vérifier les priorités autorisées
$prioritesAutorisees = ['basse', 'moyenne', 'haute'];

if (!in_array($priorite, $prioritesAutorisees, true)) {
    http_response_code(400);
    echo json_encode(["message" => "Priorité invalide"]);
    exit;
}

// Vérifier le format de la date
$dateObjet = DateTime::createFromFormat('!Y-m-d', $date);

if (!$dateObjet || $dateObjet->format('Y-m-d') !== $date) {
    http_response_code(400);
    echo json_encode(["message" => "Date invalide"]);
    exit;
}

// Enregistrer la tâche
try {
    $sql = "INSERT INTO taches
            (titre, categorie, priorite, date_echeance, terminee)
            VALUES (?, ?, ?, ?, 0)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titre, $categorie, $priorite, $date]);

    echo json_encode(["message" => "Tâche ajoutée avec succès"]);

} catch (PDOException $e) {
    error_log("Erreur ajout tâche : " . $e->getMessage());

    http_response_code(500);
    echo json_encode(["message" => "Erreur lors de l'ajout de la tâche"]);
}
?>