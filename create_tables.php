<?php
/**
 * Script de création des tables pour l'application de diplomation
 * Exécutez ce script après avoir créé la base de données dans phpMyAdmin
 */

// Configuration de la base de données
$host = 'localhost';
$dbname = 'diplomation_db';
$username = 'root';
$password = '';

try {
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>Création des tables pour l'application de diplomation</h1>\n";
    echo "<p>Connexion à la base de données réussie.</p>\n";
    
    // 1. Création de la table etudiants
    echo "<h2>1. Création de la table 'etudiants'</h2>\n";
    $sql_etudiants = "CREATE TABLE IF NOT EXISTS etudiants (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        prenom VARCHAR(100) NOT NULL,
        matricule VARCHAR(20) UNIQUE NOT NULL,
        sexe ENUM('M', 'F') NOT NULL,
        date_naissance DATE NOT NULL,
        lieu_naissance VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql_etudiants);
    echo "<p style='color: green;'>✓ Table 'etudiants' créée avec succès</p>\n";
    
    // 2. Création de la table pieces
    echo "<h2>2. Création de la table 'pieces'</h2>\n";
    $sql_pieces = "CREATE TABLE IF NOT EXISTS pieces (
        id INT AUTO_INCREMENT PRIMARY KEY,
        etudiant_id INT NOT NULL,
        piece_name VARCHAR(100) NOT NULL,
        present BOOLEAN DEFAULT FALSE,
        date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE,
        UNIQUE KEY unique_piece_etudiant (etudiant_id, piece_name)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql_pieces);
    echo "<p style='color: green;'>✓ Table 'pieces' créée avec succès</p>\n";
    
    // 3. Vérification de la création des tables
    echo "<h2>3. Vérification des tables créées</h2>\n";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<ul>\n";
    foreach ($tables as $table) {
        echo "<li style='color: blue;'>✓ Table '$table' existe</li>\n";
    }
    echo "</ul>\n";
    
    // 4. Insertion des données de test
    echo "<h2>4. Insertion des données de test</h2>\n";
    
    // Vérifier si des données existent déjà
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiants");
    $stmt->execute();
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        echo "<p style='color: orange;'>⚠ Des données existent déjà dans la table etudiants</p>\n";
    } else {
        // Données de test
        $etudiants = [
            ['nom' => 'Dupont', 'prenom' => 'Marie', 'matricule' => 'ICT2021001', 'sexe' => 'F', 'date_naissance' => '2000-05-15', 'lieu_naissance' => 'Yaoundé'],
            ['nom' => 'Ngono', 'prenom' => 'Jean', 'matricule' => 'ICT2021002', 'sexe' => 'M', 'date_naissance' => '1999-08-22', 'lieu_naissance' => 'Douala'],
            ['nom' => 'Fotsing', 'prenom' => 'Sarah', 'matricule' => 'ICT2021003', 'sexe' => 'F', 'date_naissance' => '2001-03-10', 'lieu_naissance' => 'Bafoussam'],
            ['nom' => 'Tchokouani', 'prenom' => 'Pierre', 'matricule' => 'ICT2021004', 'sexe' => 'M', 'date_naissance' => '2000-11-28', 'lieu_naissance' => 'Garoua'],
            ['nom' => 'Mvondo', 'prenom' => 'Alice', 'matricule' => 'ICT2021005', 'sexe' => 'F', 'date_naissance' => '2001-07-03', 'lieu_naissance' => 'Bamenda'],
            ['nom' => 'Etoa', 'prenom' => 'David', 'matricule' => 'ICT2021006', 'sexe' => 'M', 'date_naissance' => '1999-12-14', 'lieu_naissance' => 'Kribi'],
            ['nom' => 'Nguemo', 'prenom' => 'Claire', 'matricule' => 'ICT2021007', 'sexe' => 'F', 'date_naissance' => '2000-09-05', 'lieu_naissance' => 'Bertoua'],
            ['nom' => 'Kouam', 'prenom' => 'Thomas', 'matricule' => 'ICT2021008', 'sexe' => 'M', 'date_naissance' => '2001-01-20', 'lieu_naissance' => 'Ebolowa'],
            ['nom' => 'Mefire', 'prenom' => 'Sophie', 'matricule' => 'ICT2021009', 'sexe' => 'F', 'date_naissance' => '2000-06-12', 'lieu_naissance' => 'Maroua'],
            ['nom' => 'Tchakounte', 'prenom' => 'Marc', 'matricule' => 'ICT2021010', 'sexe' => 'M', 'date_naissance' => '1999-04-30', 'lieu_naissance' => 'Ngaoundéré']
        ];

        $stmt = $pdo->prepare("INSERT INTO etudiants (nom, prenom, matricule, sexe, date_naissance, lieu_naissance) VALUES (?, ?, ?, ?, ?, ?)");

        foreach ($etudiants as $etudiant) {
            $stmt->execute([
                $etudiant['nom'],
                $etudiant['prenom'],
                $etudiant['matricule'],
                $etudiant['sexe'],
                $etudiant['date_naissance'],
                $etudiant['lieu_naissance']
            ]);
        }
        echo "<p style='color: green;'>✓ 10 étudiants ajoutés avec succès</p>\n";

        // Ajouter les pièces pour chaque étudiant
        $pieces_requises = [
            'Acte de naissance',
            'Relevé de notes L1',
            'Relevé de notes L2',
            'Relevé de notes L3',
            'Photo d\'identité',
            'Certificat de nationalité',
            'Attestation de réussite',
            'Fiche d\'inscription'
        ];

        $stmt_pieces = $pdo->prepare("INSERT INTO pieces (etudiant_id, piece_name, present) VALUES (?, ?, ?)");

        // Étudiant 1 (dossier complet)
        foreach ($pieces_requises as $piece) {
            $stmt_pieces->execute([1, $piece, true]);
        }

        // Étudiant 2 (dossier partiellement complet)
        $pieces_presentes = ['Acte de naissance', 'Relevé de notes L1', 'Photo d\'identité', 'Fiche d\'inscription'];
        foreach ($pieces_requises as $piece) {
            $present = in_array($piece, $pieces_presentes);
            $stmt_pieces->execute([2, $piece, $present]);
        }

        // Étudiant 3 (dossier incomplet)
        $pieces_presentes = ['Acte de naissance', 'Photo d\'identité'];
        foreach ($pieces_requises as $piece) {
            $present = in_array($piece, $pieces_presentes);
            $stmt_pieces->execute([3, $piece, $present]);
        }

        // Ajouter quelques pièces pour les autres étudiants
        for ($i = 4; $i <= 10; $i++) {
            $nb_pieces = rand(3, 7); // Entre 3 et 7 pièces
            $pieces_aleatoires = array_rand(array_flip($pieces_requises), $nb_pieces);
            
            foreach ($pieces_requises as $piece) {
                $present = in_array($piece, $pieces_aleatoires);
                $stmt_pieces->execute([$i, $piece, $present]);
            }
        }
        echo "<p style='color: green;'>✓ Pièces ajoutées pour tous les étudiants</p>\n";
    }
    
    // 5. Vérification finale
    echo "<h2>5. Vérification finale</h2>\n";
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiants");
    $stmt->execute();
    $nb_etudiants = $stmt->fetchColumn();
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM pieces");
    $stmt->execute();
    $nb_pieces = $stmt->fetchColumn();
    
    echo "<p><strong>Nombre d'étudiants :</strong> $nb_etudiants</p>\n";
    echo "<p><strong>Nombre de pièces :</strong> $nb_pieces</p>\n";
    
    echo "<h2>✅ Configuration terminée avec succès !</h2>\n";
    echo "<p style='color: green; font-weight: bold;'>Votre base de données est maintenant prête.</p>\n";
    echo "<p><a href='index.html' style='background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Accéder à l'application</a></p>\n";
    
} catch (PDOException $e) {
    echo "<h1>Erreur de configuration</h1>\n";
    echo "<p style='color: red;'>Erreur : " . $e->getMessage() . "</p>\n";
    echo "<h2>Vérifications à faire :</h2>\n";
    echo "<ul>\n";
    echo "<li>XAMPP est-il démarré ? (Apache et MySQL)</li>\n";
    echo "<li>La base de données 'diplomation_db' existe-t-elle ?</li>\n";
    echo "<li>Les paramètres de connexion sont-ils corrects ?</li>\n";
    echo "</ul>\n";
    echo "<p><strong>Pour créer la base de données :</strong></p>\n";
    echo "<ol>\n";
    echo "<li>Ouvrez phpMyAdmin : <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>\n";
    echo "<li>Cliquez sur 'Nouvelle base de données'</li>\n";
    echo "<li>Nom : <strong>diplomation_db</strong></li>\n";
    echo "<li>Interclassement : <strong>utf8mb4_unicode_ci</strong></li>\n";
    echo "<li>Cliquez sur 'Créer'</li>\n";
    echo "<li>Revenez sur cette page</li>\n";
    echo "</ol>\n";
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
    display: inline-block;
    margin-top: 20px;
}

a:hover {
    background: #1d4ed8 !important;
}
</style> 