<?php
// Script de test simple pour vérifier l'API des catégories

echo "🔍 Test de l'API des catégories (version corrigée)\n\n";

$test_data = [
    'code' => 'TEST' . rand(100, 999),
    'nom' => 'Catégorie Test Corrigée',
    'description' => 'Test de l\'API corrigée',
    'couleur' => '#00FF00'
];

echo "1️⃣ Création d'une catégorie...\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8080/api/categories.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($test_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Code HTTP: $http_code\n";
echo "Réponse: $response\n\n";

if ($http_code == 201 || $http_code == 200) {
    $data = json_decode($response, true);
    if ($data && isset($data['data']['id'])) {
        $category_id = $data['data']['id'];
        echo "✅ Catégorie créée avec succès (ID: $category_id)\n";
        
        echo "2️⃣ Modification de la catégorie...\n";
        
        $update_data = [
            'nom' => 'Catégorie Corrigée et Modifiée',
            'description' => 'Modification réussie'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost:8080/api/categories.php?id=' . $category_id);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($update_data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
        $update_response = curl_exec($ch);
        $update_http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "Code HTTP: $update_http_code\n";
        echo "Réponse: $update_response\n";
        
        if ($update_http_code == 200) {
            echo "✅ Modification réussie !\n";
            echo "🎉 L'API fonctionne correctement !\n";
        } else {
            echo "❌ Erreur lors de la modification\n";
        }
    } else {
        echo "❌ Réponse inattendue lors de la création\n";
    }
} else {
    echo "❌ Erreur lors de la création\n";
    if ($http_code >= 500) {
        echo "   → Erreur serveur (PHP). Vérifiez les logs du serveur.\n";
    } elseif ($http_code >= 400) {
        echo "   → Erreur client. Vérifiez les données envoyées.\n";
    }
}

echo "\n🏁 Test terminé.\n";
?>