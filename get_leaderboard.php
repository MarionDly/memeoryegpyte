<?php
require_once 'db_config.php';

$level = isset($_GET['level']) ? $_GET['level'] : 'medium';

if (!in_array($level, ['easy', 'medium', 'hard'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Niveau invalide']);
    exit;
}

try {
    $stmt = $mysqlClient->prepare(
        "SELECT name, score, DATE_FORMAT(date, '%d/%m/%Y %H:%i') as date_formatted 
         FROM memory_scores 
         WHERE level = :level 
         ORDER BY score ASC, date ASC 
         LIMIT 10"
    );
    
    $stmt->execute(['level' => $level]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'scores' => $results,
        'level' => $level
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Erreur lors de la récupération des scores']);
}
?>