<?php
/**
 * Script de diagnostic pour identifier les problèmes
 */

echo "<h1>Diagnostic de l'application de diplomation</h1>\n";

// 1. Test de base PHP
echo "<h2>1. Test PHP de base</h2>\n";
echo "<p style='color: green;'>✓ PHP fonctionne (version " . phpversion() . ")</p>\n";

// 2. Test PDO
echo "<h2>2. Test PDO</h2>\n";
if (extension_loaded('pdo_mysql')) {
    echo "<p style='color: green;'>✓ Extension PDO MySQL disponible</p>\n";
} else {
    echo "<p style='color: red;'>✗ Extension PDO MySQL manquante</p>\n";
}

// 3. Test de connexion à la base de données
echo "<h2>3. Test de connexion à la base de données</h2>\n";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=diplomation_db", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green;'>✓ Connexion à la base de données réussie</p>\n";
    
    // Vérifier les tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($tables) > 0) {
        echo "<p style='color: green;'>✓ Tables trouvées : " . implode(', ', $tables) . "</p>\n";
        
        // Vérifier les données
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiants");
        $stmt->execute();
        $nb_etudiants = $stmt->fetchColumn();
        echo "<p>Nombre d'étudiants : $nb_etudiants</p>\n";
        
    } else {
        echo "<p style='color: red;'>✗ Aucune table trouvée</p>\n";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Erreur de connexion : " . $e->getMessage() . "</p>\n";
}

// 4. Test des fichiers API
echo "<h2>4. Test des fichiers API</h2>\n";
$api_files = [
    'api/config/database.php',
    'api/etudiants.php',
    'api/pieces.php'
];

foreach ($api_files as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ $file existe</p>\n";
    } else {
        echo "<p style='color: red;'>✗ $file manquant</p>\n";
    }
}

// 5. Test direct de l'API étudiants
echo "<h2>5. Test direct de l'API étudiants</h2>\n";
try {
    // Inclure le fichier de configuration
    require_once 'api/config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        $sql = "SELECT e.*, GROUP_CONCAT(CASE WHEN p.present = 1 THEN p.piece_name END) as pieces_presentes
                FROM etudiants e
                LEFT JOIN pieces p ON e.id = p.etudiant_id
                GROUP BY e.id
                ORDER BY e.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $etudiants = $stmt->fetchAll();
        
        echo "<p style='color: green;'>✓ Requête SQL réussie</p>\n";
        echo "<p>Nombre d'étudiants récupérés : " . count($etudiants) . "</p>\n";
        
        if (count($etudiants) > 0) {
            echo "<p>Premier étudiant : " . $etudiants[0]['nom'] . " " . $etudiants[0]['prenom'] . "</p>\n";
        }
        
    } else {
        echo "<p style='color: red;'>✗ Impossible de se connecter à la base de données</p>\n";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Erreur lors du test de l'API : " . $e->getMessage() . "</p>\n";
}

// 6. Test de l'URL de l'API
echo "<h2>6. Test de l'URL de l'API</h2>\n";
$api_url = 'http://localhost/diplomation/api/etudiants.php';
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 5
    ]
]);

$response = @file_get_contents($api_url, false, $context);
if ($response !== false) {
    $data = json_decode($response, true);
    if ($data && isset($data['success'])) {
        if ($data['success']) {
            echo "<p style='color: green;'>✓ API accessible et fonctionnelle</p>\n";
            echo "<p>Nombre d'étudiants via API : " . count($data['data']) . "</p>\n";
        } else {
            echo "<p style='color: orange;'>⚠ API accessible mais erreur : " . ($data['message'] ?? 'Erreur inconnue') . "</p>\n";
        }
    } else {
        echo "<p style='color: red;'>✗ API accessible mais réponse invalide</p>\n";
        echo "<p>Réponse brute : " . substr($response, 0, 200) . "...</p>\n";
    }
} else {
    echo "<p style='color: red;'>✗ Impossible d'accéder à l'API</p>\n";
    echo "<p>Vérifiez que :</p>\n";
    echo "<ul>\n";
    echo "<li>XAMPP Apache est démarré</li>\n";
    echo "<li>L'URL est correcte : $api_url</li>\n";
    echo "<li>Les fichiers sont dans le bon dossier</li>\n";
    echo "</ul>\n";
}

// 7. Instructions de résolution
echo "<h2>7. Instructions de résolution</h2>\n";
echo "<p>Si vous avez des erreurs :</p>\n";
echo "<ol>\n";
echo "<li><strong>Démarrez XAMPP</strong> : Apache + MySQL</li>\n";
echo "<li><strong>Créez la base de données</strong> : <a href='create_tables.php'>create_tables.php</a></li>\n";
echo "<li><strong>Vérifiez les permissions</strong> des fichiers</li>\n";
echo "<li><strong>Consultez les logs</strong> : C:\\xampp\\apache\\logs\\error.log</li>\n";
echo "</ol>\n";

echo "<h2>8. Liens utiles</h2>\n";
echo "<ul>\n";
echo "<li><a href='index.html'>Application principale</a></li>\n";
echo "<li><a href='create_tables.php'>Créer les tables</a></li>\n";
echo "<li><a href='test_api.php'>Test complet des API</a></li>\n";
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