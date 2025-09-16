<?php
// Configuration de la base de données
class Database {
    private $host = 'localhost';
    private $db_name = 'diplomation_db';
    private $username = 'root';
    private $password = '';
    private $conn;

    // Connexion à la base de données
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException $exception) {
            echo "Erreur de connexion: " . $exception->getMessage();
        }

        return $this->conn;
    }

    // Création de la base de données si elle n'existe pas
    public function createDatabase() {
        try {
            $pdo = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $sql = "CREATE DATABASE IF NOT EXISTS " . $this->db_name . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
            $pdo->exec($sql);
            
            return true;
        } catch(PDOException $exception) {
            echo "Erreur lors de la création de la base de données: " . $exception->getMessage();
            return false;
        }
    }

    // Création des tables
    public function createTables() {
        $conn = $this->getConnection();
        
        if (!$conn) {
            return false;
        }

        try {
            // Table des étudiants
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
            
            $conn->exec($sql_etudiants);

            // Table des pièces
            $sql_pieces = "CREATE TABLE IF NOT EXISTS pieces (
                id INT AUTO_INCREMENT PRIMARY KEY,
                etudiant_id INT NOT NULL,
                piece_name VARCHAR(100) NOT NULL,
                present BOOLEAN DEFAULT FALSE,
                date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (etudiant_id) REFERENCES etudiants(id) ON DELETE CASCADE,
                UNIQUE KEY unique_piece_etudiant (etudiant_id, piece_name)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
            
            $conn->exec($sql_pieces);

            return true;
        } catch(PDOException $exception) {
            echo "Erreur lors de la création des tables: " . $exception->getMessage();
            return false;
        }
    }

    // Insertion des données de test
    public function insertTestData() {
        $conn = $this->getConnection();
        
        if (!$conn) {
            return false;
        }

        try {
            // Vérifier si des données existent déjà
            $stmt = $conn->prepare("SELECT COUNT(*) FROM etudiants");
            $stmt->execute();
            if ($stmt->fetchColumn() > 0) {
                return true; // Les données existent déjà
            }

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

            $stmt = $conn->prepare("INSERT INTO etudiants (nom, prenom, matricule, sexe, date_naissance, lieu_naissance) VALUES (?, ?, ?, ?, ?, ?)");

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

            // Ajouter quelques pièces pour certains étudiants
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

            $stmt_pieces = $conn->prepare("INSERT INTO pieces (etudiant_id, piece_name, present) VALUES (?, ?, ?)");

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

            return true;
        } catch(PDOException $exception) {
            echo "Erreur lors de l'insertion des données de test: " . $exception->getMessage();
            return false;
        }
    }
}
?> 