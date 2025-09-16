<?php
// Script de nettoyage pour s'assurer que les règles métier sont respectées
// Une pièce ne peut être présente que si un PDF est uploadé

require_once 'api/config/database.php';

try {
    $database = new Database();
    $conn = $database->getConnection();

    echo "Début du nettoyage des données...\n";

    // 1. Marquer comme absentes toutes les pièces présentes sans fichier PDF
    $sql = "UPDATE pieces SET present = 0, file_path = NULL, uploaded_at = NULL 
            WHERE present = 1 AND (file_path IS NULL OR file_path = '')";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $cleanedCount = $stmt->rowCount();
    
    if ($cleanedCount > 0) {
        echo "✓ $cleanedCount pièces marquées comme présentes sans PDF ont été corrigées\n";
    } else {
        echo "✓ Aucune pièce à corriger\n";
    }

    // 2. Vérifier les fichiers orphelins (fichiers physiques sans entrée en base)
    $uploadDir = 'uploads/pieces/';
    if (file_exists($uploadDir)) {
        $files = glob($uploadDir . '*.pdf');
        $orphanCount = 0;
        
        foreach ($files as $file) {
            $fileName = basename($file);
            $sql = "SELECT COUNT(*) as count FROM pieces WHERE file_path = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$fileName]);
            $result = $stmt->fetch();
            
            if ($result['count'] == 0) {
                unlink($file);
                $orphanCount++;
            }
        }
        
        if ($orphanCount > 0) {
            echo "✓ $orphanCount fichiers PDF orphelins supprimés\n";
        } else {
            echo "✓ Aucun fichier orphelin trouvé\n";
        }
    }

    // 3. Statistiques finales
    $sql = "SELECT 
                COUNT(*) as total_pieces,
                SUM(CASE WHEN present = 1 THEN 1 ELSE 0 END) as pieces_presentes,
                SUM(CASE WHEN present = 0 THEN 1 ELSE 0 END) as pieces_absentes,
                SUM(CASE WHEN present = 1 AND file_path IS NOT NULL THEN 1 ELSE 0 END) as pieces_avec_pdf
            FROM pieces";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $stats = $stmt->fetch();

    echo "\n📊 Statistiques après nettoyage :\n";
    echo "- Total des pièces : " . $stats['total_pieces'] . "\n";
    echo "- Pièces marquées comme présentes : " . $stats['pieces_presentes'] . "\n";
    echo "- Pièces marquées comme absentes : " . $stats['pieces_absentes'] . "\n";
    echo "- Pièces avec PDF uploadé : " . $stats['pieces_avec_pdf'] . "\n";

    // Vérification de cohérence
    if ($stats['pieces_presentes'] == $stats['pieces_avec_pdf']) {
        echo "✅ Cohérence parfaite : Toutes les pièces présentes ont un PDF\n";
    } else {
        echo "⚠️ Incohérence détectée : Certaines pièces présentes n'ont pas de PDF\n";
    }

    echo "\n✅ Nettoyage terminé avec succès !\n";
    echo "Les règles métier sont maintenant respectées.\n";

} catch (Exception $e) {
    echo "❌ Erreur lors du nettoyage: " . $e->getMessage() . "\n";
}
?> 