<?php
/**
 * Script de test des API
 * Vérifie que toutes les API fonctionnent correctement
 */

echo "<h1>Test des API - Application de diplomation</h1>\n";

// Test de connexion à la base de données
echo "<h2>1. Test de connexion à la base de données</h2>\n";
try {
    require_once 'api/config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "<p style='color: green;'>✓ Connexion à la base de données réussie</p>\n";
        
        // Vérifier les tables
        $stmt = $conn->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<p><strong>Tables trouvées :</strong></p>\n";
        echo "<ul>\n";
        foreach ($tables as $table) {
            echo "<li style='color: blue;'>✓ $table</li>\n";
        }
        echo "</ul>\n";
        
        // Vérifier les données
        $stmt = $conn->prepare("SELECT COUNT(*) FROM etudiants");
        $stmt->execute();
        $nb_etudiants = $stmt->fetchColumn();
        
        $stmt = $conn->prepare("SELECT COUNT(*) FROM pieces");
        $stmt->execute();
        $nb_pieces = $stmt->fetchColumn();
        
        echo "<p><strong>Données :</strong> $nb_etudiants étudiants, $nb_pieces pièces</p>\n";
        
    } else {
        echo "<p style='color: red;'>✗ Erreur de connexion à la base de données</p>\n";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur : " . $e->getMessage() . "</p>\n";
}

// Test de l'API des étudiants
echo "<h2>2. Test de l'API des étudiants</h2>\n";
try {
    $url = 'http://localhost/diplomation/api/etudiants.php';
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => 'Content-Type: application/json'
        ]
    ]);
    
    $response = file_get_contents($url, false, $context);
    
    if ($response !== false) {
        $data = json_decode($response, true);
        if ($data && isset($data['success']) && $data['success']) {
            echo "<p style='color: green;'>✓ API étudiants fonctionne</p>\n";
            echo "<p><strong>Nombre d'étudiants récupérés :</strong> " . count($data['data']) . "</p>\n";
        } else {
            echo "<p style='color: red;'>✗ Erreur API étudiants : " . ($data['message'] ?? 'Erreur inconnue') . "</p>\n";
        }
    } else {
        echo "<p style='color: red;'>✗ Impossible d'accéder à l'API étudiants</p>\n";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur test API étudiants : " . $e->getMessage() . "</p>\n";
}

// Test de l'API des pièces
echo "<h2>3. Test de l'API des pièces</h2>\n";
try {
    $url = 'http://localhost/diplomation/api/pieces.php?action=requises';
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => 'Content-Type: application/json'
        ]
    ]);
    
    $response = file_get_contents($url, false, $context);
    
    if ($response !== false) {
        $data = json_decode($response, true);
        if ($data && isset($data['success']) && $data['success']) {
            echo "<p style='color: green;'>✓ API pièces fonctionne</p>\n";
            echo "<p><strong>Pièces requises :</strong> " . count($data['data']) . "</p>\n";
        } else {
            echo "<p style='color: red;'>✗ Erreur API pièces : " . ($data['message'] ?? 'Erreur inconnue') . "</p>\n";
        }
    } else {
        echo "<p style='color: red;'>✗ Impossible d'accéder à l'API pièces</p>\n";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur test API pièces : " . $e->getMessage() . "</p>\n";
}

// Test de création d'un étudiant
echo "<h2>4. Test de création d'un étudiant</h2>\n";
try {
    $url = 'http://localhost/diplomation/api/etudiants.php';
    $data = [
        'nom' => 'Test',
        'prenom' => 'Utilisateur',
        'matricule' => 'ICT2021999',
        'sexe' => 'M',
        'date_naissance' => '2000-01-01',
        'lieu_naissance' => 'Test City'
    ];
    
    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => 'Content-Type: application/x-www-form-urlencoded',
            'content' => http_build_query($data)
        ]
    ]);
    
    $response = file_get_contents($url, false, $context);
    
    if ($response !== false) {
        $result = json_decode($response, true);
        if ($result && isset($result['success']) && $result['success']) {
            echo "<p style='color: green;'>✓ Création d'étudiant réussie</p>\n";
            echo "<p><strong>ID créé :</strong> " . $result['data']['id'] . "</p>\n";
        } else {
            echo "<p style='color: orange;'>⚠ Erreur création étudiant : " . ($result['message'] ?? 'Erreur inconnue') . "</p>\n";
        }
    } else {
        echo "<p style='color: red;'>✗ Impossible de créer un étudiant</p>\n";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur test création étudiant : " . $e->getMessage() . "</p>\n";
}

// Vérification des fichiers
echo "<h2>5. Vérification des fichiers</h2>\n";
$files_to_check = [
    'api/config/database.php',
    'api/etudiants.php',
    'api/pieces.php',
    'assets/js/app.js',
    'assets/css/style.css',
    'index.html'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ $file existe</p>\n";
    } else {
        echo "<p style='color: red;'>✗ $file manquant</p>\n";
    }
}

// Instructions de résolution
echo "<h2>6. Instructions de résolution</h2>\n";
echo "<p>Si vous avez des erreurs :</p>\n";
echo "<ol>\n";
echo "<li>Vérifiez que XAMPP est démarré (Apache + MySQL)</li>\n";
echo "<li>Exécutez le script de création des tables : <a href='create_tables.php'>create_tables.php</a></li>\n";
echo "<li>Vérifiez que la base de données 'diplomation_db' existe</li>\n";
echo "<li>Vérifiez les permissions des fichiers</li>\n";
echo "<li>Consultez les logs d'erreur Apache</li>\n";
echo "</ol>\n";

echo "<h2>7. Liens utiles</h2>\n";
echo "<ul>\n";
echo "<li><a href='index.html'>Application principale</a></li>\n";
echo "<li><a href='create_tables.php'>Créer les tables</a></li>\n";
echo "<li><a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>\n";
echo "</ul>\n";
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    line-height: 1.6;
    background-color: #f8fafc;
}

h1 {
    color: #1e293b;
    border-bottom: 3px solid #2563eb;
    padding-bottom: 10px;
}

h2 {
    color: #374151;
    margin-top: 30px;
}

p {
    margin: 10px 0;
}

ul, ol {
    background: white;
    padding: 15px 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

li {
    margin: 5px 0;
}

a {
    color: #2563eb;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style> 