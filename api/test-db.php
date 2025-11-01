<?php
// Test de base de données simple
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

try {
    $db = Database::getInstance();
    
    // Test fournisseurs
    $fournisseurs = $db->fetchAll(
        "SELECT id, raison_sociale 
         FROM tiers 
         WHERE is_active = TRUE 
           AND type = 'fournisseur' 
         ORDER BY raison_sociale ASC"
    );

    // Test catégories  
    $categories = $db->fetchAll(
        "SELECT id, nom 
         FROM categories_pieces_achat 
         WHERE actif = true 
         ORDER BY nom ASC"
    );

    echo json_encode([
        'success' => true,
        'database' => 'connected',
        'fournisseurs' => [
            'count' => count($fournisseurs),
            'data' => $fournisseurs
        ],
        'categories' => [
            'count' => count($categories),  
            'data' => $categories
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'database' => 'not_connected'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>