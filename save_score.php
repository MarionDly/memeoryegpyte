<?php
require_once 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// Validation des données
if (!isset($data['name']) || !isset($data['score']) || !isset($data['level'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Données manquantes']);
    exit;
}

$name = trim($data['name']);
$score = intval($data['score']);
$level = $data['level'];

// Validation
if (empty($name) || $score < 1) {
    http_response_code(400);
    echo json_encode(['error' => 'Données invalides']);
    exit;
}

if (!in_array($level, ['easy', 'medium', 'hard'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Niveau invalide']);
    exit;
}

try {
    $stmt = $mysqlClient->prepare(
        "INSERT INTO memory_scores (name, score, level) VALUES (:name, :score, :level)"
    );
    
    $stmt->execute([
        'name' => substr($name, 0, 50), // Limite à 50 caractères
        'score' => $score,
        'level' => $level
    ]);
    
    echo json_encode([
        'success' => true,
        'id' => $mysqlClient->lastInsertId()
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de l\'enregistrement']);
}
?>