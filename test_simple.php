<?php
// Test simple de l'API des catégories
echo "🔍 Test simple de l'API des catégories\n\n";

// Vérifier que le fichier categories.php existe et est lisible
$api_file = __DIR__ . '/api/categories.php';
if (file_exists($api_file)) {
    echo "✅ Le fichier categories.php existe\n";
    
    // Test de syntaxe PHP
    $output = [];
    $return_var = 0;
    exec("php -l " . escapeshellarg($api_file), $output, $return_var);
    
    if ($return_var === 0) {
        echo "✅ Syntaxe PHP correcte\n";
    } else {
        echo "❌ Erreur de syntaxe PHP:\n";
        echo implode("\n", $output);
    }
} else {
    echo "❌ Le fichier categories.php n'existe pas\n";
}

// Test avec curl simple
echo "\n🌐 Test de connectivité...\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost:8080/api/categories.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);

$response = curl_exec($ch);
$error = curl_error($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($error) {
    echo "❌ Erreur curl: $error\n";
} else {
    echo "✅ Connecté, Code HTTP: $http_code\n";
    echo "Réponse reçue (" . strlen($response) . " caractères):\n";
    echo $response . "\n";
}

// Vérifier la structure des données de catégorie
echo "\n📋 Test de création de catégorie via fonction directe...\n";

try {
    // Simuler une création de catégorie
    $test_data = [
        'code' => 'TEST999',
        'nom' => 'Catégorie Test',
        'description' => 'Test',
        'couleur' => '#FF0000'
    ];
    
    echo "Données de test: " . json_encode($test_data, JSON_PRETTY_PRINT) . "\n";
    
    // Vérifier que les fonctions utilitaires existent
    if (function_exists('handleError')) {
        echo "✅ Fonction handleError existe\n";
    } else {
        echo "❌ Fonction handleError n'existe pas\n";
    }
    
    if (function_exists('jsonResponse')) {
        echo "✅ Fonction jsonResponse existe\n";
    } else {
        echo "❌ Fonction jsonResponse n'existe pas\n";
    }
    
} catch (Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
}

echo "\n🏁 Test terminé.\n";
?>