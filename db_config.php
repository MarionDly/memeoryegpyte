<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET');
header('Access-Control-Allow-Headers: Content-Type');

try {
    if (strpos($_SERVER['HTTP_HOST'], "localhost") !== false) {
        // Connexion locale
        $mysqlClient = new PDO(
            'mysql:host=localhost;dbname=memory;charset=utf8mb4', 
            'root', 
            '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } else {
        // Connexion serveur de production
        $mysqlClient = new PDO(
            'mysql:host=localhost;dbname=mdelay;charset=utf8mb4', 
            'mdelay', 
            'rtCq4XB9Dgim6v8U',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Base de données inaccessible']);
    exit;
}
?>