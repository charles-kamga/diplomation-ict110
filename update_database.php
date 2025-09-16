<?php
// Script de mise à jour de la base de données pour ajouter les colonnes de fichiers PDF

require_once 'api/config/database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();

    echo "Début de la mise à jour de la base de données...\n";

    // Vérifier si les colonnes existent déjà
    $sql = "SHOW COLUMNS FROM pieces LIKE 'file_path'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $filePathExists = $stmt->fetch();

    if (!$filePathExists) {
        // Ajouter la colonne file_path
        $sql = "ALTER TABLE pieces ADD COLUMN file_path VARCHAR(255) NULL AFTER present";
        $conn->exec($sql);
        echo "✓ Colonne 'file_path' ajoutée\n";
    } else {
        echo "✓ Colonne 'file_path' existe déjà\n";
    }

    // Vérifier si la colonne uploaded_at existe
    $sql = "SHOW COLUMNS FROM pieces LIKE 'uploaded_at'";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $uploadedAtExists = $stmt->fetch();

    if (!$uploadedAtExists) {
        // Ajouter la colonne uploaded_at
        $sql = "ALTER TABLE pieces ADD COLUMN uploaded_at TIMESTAMP NULL AFTER file_path";
        $conn->exec($sql);
        echo "✓ Colonne 'uploaded_at' ajoutée\n";
    } else {
        echo "✓ Colonne 'uploaded_at' existe déjà\n";
    }

    // Créer le dossier d'upload s'il n'existe pas
    $uploadDir = 'uploads/pieces/';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
        echo "✓ Dossier d'upload créé: $uploadDir\n";
    } else {
        echo "✓ Dossier d'upload existe déjà: $uploadDir\n";
    }

    echo "\n✅ Mise à jour de la base de données terminée avec succès !\n";
    echo "Vous pouvez maintenant utiliser la fonctionnalité d'upload de PDF.\n";

} catch (Exception $e) {
    echo "❌ Erreur lors de la mise à jour: " . $e->getMessage() . "\n";
}
?> 