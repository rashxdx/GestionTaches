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

// Vérifier les types des données
if (
    !isset($data['titre'], $data['categorie'], $data['priorite'], $data['date_limite']) ||
    !is_string($data['titre']) ||
    !is_string($data['categorie']) ||
    !is_string($data['priorite']) ||
    !is_string($data['date_limite'])
) {
    http_response_code(400);
    echo json_encode(["message" => "Données invalides"]);
    exit;
}

// Nettoyer les données
$titre = trim($data['titre']);
$categorie = trim($data['categorie']);
$priorite = trim($data['priorite']);
$dateLimite = $data['date_limite'];

// Vérifier les champs obligatoires
if (
    $titre === '' ||
    $categorie === '' ||
    $priorite === '' ||
    $dateLimite === ''
) {
    http_response_code(400);
    echo json_encode(["message" => "Tous les champs sont obligatoires"]);
    exit;
}

// Vérifier la longueur du titre
if (mb_strlen($titre) > 255) {
    http_response_code(400);
    echo json_encode(["message" => "Le titre ne doit pas dépasser 255 caractères"]);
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
$dateObjet = DateTime::createFromFormat('!Y-m-d', $dateLimite);

if (!$dateObjet || $dateObjet->format('Y-m-d') !== $dateLimite) {
    http_response_code(400);
    echo json_encode(["message" => "Date invalide"]);
    exit;
}

// Enregistrer la tâche dans la base de données
try {
    $sql = "INSERT INTO taches
            (titre, categorie, priorite, date_limite, statut, date_creation)
            VALUES (?, ?, ?, ?, 0, CURRENT_TIMESTAMP)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $titre,
        $categorie,
        $priorite,
        $dateLimite
    ]);

    echo json_encode([
        "message" => "Tâche ajoutée avec succès",
        "id" => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {

    error_log("Erreur ajout tâche : " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "message" => "Erreur lors de l'ajout de la tâche"
    ]);
}