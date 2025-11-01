<?php
/**
 * Script de test pour vérifier que l'API des catégories fonctionne correctement
 */

echo "🔍 Test de l'API des catégories\n\n";

// Configuration
$api_url = 'http://localhost:8080/api/categories.php';
$test_data = [
    'code' => 'TEST' . rand(100, 999),
    'nom' => 'Catégorie de test',
    'description' => 'Test de l\'API',
    'couleur' => '#FF0000'
];

echo "1️⃣ Test de création d'une catégorie...\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($test_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Code HTTP: $http_code\n";
echo "Réponse: $response\n\n";

if ($http_code == 201 || $http_code == 200) {
    $data = json_decode($response, true);
    if ($data && isset($data['data']['id'])) {
        $category_id = $data['data']['id'];
        echo "2️⃣ Test de modification de la catégorie (ID: $category_id)...\n";
        
        $update_data = [
            'nom' => 'Catégorie modifiée',
            'description' => 'Description modifiée'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url . '?id=' . $category_id);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($update_data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        
        $update_response = curl_exec($ch);
        $update_http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "Code HTTP: $update_http_code\n";
        echo "Réponse: $update_response\n";
        
        if ($update_http_code == 200) {
            echo "✅ Test réussi ! L'API fonctionne correctement.\n";
        } else {
            echo "❌ Erreur lors de la modification\n";
        }
    }
} else {
    echo "❌ Erreur lors de la création\n";
}

echo "\n🏁 Test terminé.\n";
?>