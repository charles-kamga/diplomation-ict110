<?php
/**
 * Script d'initialisation de l'application de gestion des dossiers de diplomation
 * Ce script configure la base de données et insère les données de test
 */

require_once 'api/config/database.php';

echo "<h1>Configuration de l'application de diplomation</h1>\n";
echo "<p>Initialisation en cours...</p>\n";

try {
    $database = new Database();
    
    // Étape 1: Créer la base de données
    echo "<h2>Étape 1: Création de la base de données</h2>\n";
    if ($database->createDatabase()) {
        echo "<p style='color: green;'>✓ Base de données créée avec succès</p>\n";
    } else {
        echo "<p style='color: red;'>✗ Erreur lors de la création de la base de données</p>\n";
        exit;
    }
    
    // Étape 2: Créer les tables
    echo "<h2>Étape 2: Création des tables</h2>\n";
    if ($database->createTables()) {
        echo "<p style='color: green;'>✓ Tables créées avec succès</p>\n";
    } else {
        echo "<p style='color: red;'>✗ Erreur lors de la création des tables</p>\n";
        exit;
    }
    
    // Étape 3: Insérer les données de test
    echo "<h2>Étape 3: Insertion des données de test</h2>\n";
    if ($database->insertTestData()) {
        echo "<p style='color: green;'>✓ Données de test insérées avec succès</p>\n";
    } else {
        echo "<p style='color: orange;'>⚠ Données de test déjà présentes ou erreur lors de l'insertion</p>\n";
    }
    
    echo "<h2>Configuration terminée !</h2>\n";
    echo "<p style='color: green; font-weight: bold;'>L'application est prête à être utilisée.</p>\n";
    echo "<p><a href='index.html' style='background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Accéder à l'application</a></p>\n";
    
    // Afficher les informations de connexion
    echo "<h3>Informations de connexion :</h3>\n";
    echo "<ul>\n";
    echo "<li><strong>Base de données :</strong> diplomation_db</li>\n";
    echo "<li><strong>Utilisateur :</strong> root</li>\n";
    echo "<li><strong>Mot de passe :</strong> (vide)</li>\n";
    echo "<li><strong>Hôte :</strong> localhost</li>\n";
    echo "</ul>\n";
    
    // Afficher les données de test créées
    echo "<h3>Données de test créées :</h3>\n";
    echo "<ul>\n";
    echo "<li>10 étudiants avec des informations complètes</li>\n";
    echo "<li>8 pièces requises par étudiant</li>\n";
    echo "<li>Statuts variés (complets, partiellement complets, incomplets)</li>\n";
    echo "</ul>\n";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erreur fatale : " . $e->getMessage() . "</p>\n";
    echo "<p>Vérifiez que :</p>\n";
    echo "<ul>\n";
    echo "<li>XAMPP est démarré</li>\n";
    echo "<li>Le service MySQL est actif</li>\n";
    echo "<li>Les paramètres de connexion sont corrects</li>\n";
    echo "</ul>\n";
}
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

h3 {
    color: #4b5563;
    margin-top: 25px;
}

p {
    margin: 10px 0;
}

ul {
    background: white;
    padding: 15px 25px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

li {
    margin: 5px 0;
}

a {
    display: inline-block;
    margin-top: 20px;
}

a:hover {
    background: #1d4ed8 !important;
}
</style> 