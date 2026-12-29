<?php

require_once 'db.php';

header('Content-Type: application/json; charset=utf-8');

// Vérifier la méthode de requête
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["message" => "Méthode non autorisée"]);
    exit;
}

// Récupérer les données
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["message" => "Données invalides"]);
    exit;
}

// Vérifier les champs et leurs types
if (
    !isset(
        $data['id'],
        $data['titre'],
        $data['categorie'],
        $data['priorite'],
        $data['date_limite'],
        $data['statut']
    ) ||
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
$id = filter_var($data['id'], FILTER_VALIDATE_INT);
$titre = trim($data['titre']);
$categorie = trim($data['categorie']);
$priorite = trim($data['priorite']);
$dateLimite = $data['date_limite'];
$statut = $data['statut'];

// Vérifier les champs obligatoires
if (
    !$id ||
    $id <= 0 ||
    $titre === '' ||
    $categorie === '' ||
    $priorite === '' ||
    $dateLimite === ''
) {
    http_response_code(400);
    echo json_encode(["message" => "Champs invalides"]);
    exit;
}

// Vérifier la longueur du titre
if (mb_strlen($titre) > 255) {
    http_response_code(400);
    echo json_encode(["message" => "Titre trop long"]);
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

// Vérifier le format de la date
$dateObjet = DateTime::createFromFormat('!Y-m-d', $dateLimite);

if (!$dateObjet || $dateObjet->format('Y-m-d') !== $dateLimite) {
    http_response_code(400);
    echo json_encode(["message" => "Date invalide"]);
    exit;
}

// Vérifier le statut
if (!in_array($statut, [0, 1, '0', '1', true, false], true)) {
    http_response_code(400);
    echo json_encode(["message" => "Statut invalide"]);
    exit;
}

$statut = (int) $statut;

// Modifier la tâche
try {
    $sql = "UPDATE taches
            SET titre = ?,
                categorie = ?,
                priorite = ?,
                date_limite = ?,
                statut = ?
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $titre,
        $categorie,
        $priorite,
        $dateLimite,
        $statut,
        $id
    ]);

    if ($stmt->rowCount() === 0) {
        $check = $pdo->prepare("SELECT id FROM taches WHERE id = ?");
        $check->execute([$id]);

        if (!$check->fetch()) {
            http_response_code(404);
            echo json_encode(["message" => "Tâche introuvable"]);
            exit;
        }
    }

    echo json_encode([
        "message" => "Tâche modifiée avec succès"
    ]);

} catch (PDOException $e) {

    error_log("Erreur modification tâche : " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "message" => "Erreur lors de la modification de la tâche"
    ]);
}