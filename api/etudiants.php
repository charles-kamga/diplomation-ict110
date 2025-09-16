<?php
// --- Commandes de débogage pour afficher toutes les erreurs ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// --- Fin des commandes de débogage ---

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Gestion des requêtes OPTIONS (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/database.php';

class EtudiantController {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Récupérer tous les étudiants
    public function getAll() {
        try {
            $sql = "SELECT e.id, e.nom, e.prenom, e.matricule, e.sexe, e.date_naissance, e.lieu_naissance, e.created_at,
                           GROUP_CONCAT(CASE WHEN p.present = 1 THEN p.piece_name ELSE NULL END SEPARATOR ',') as pieces_presentes
                    FROM etudiants e
                    LEFT JOIN pieces p ON e.id = p.etudiant_id
                    GROUP BY e.id
                    ORDER BY e.created_at DESC";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Traiter les pièces pour chaque étudiant
            foreach ($etudiants as &$etudiant) {
                $etudiant['pieces'] = $etudiant['pieces_presentes'] ? explode(',', $etudiant['pieces_presentes']) : [];
                unset($etudiant['pieces_presentes']);
            }

            $this->sendResponse($etudiants);

        } catch (Exception $e) {
            $this->sendError('Erreur lors de la récupération des étudiants: ' . $e->getMessage());
        }
    }

    // Créer un nouvel étudiant
    public function create() {
        try {
            $data = $_POST;
            
            // Validation des données
            if (empty($data['nom']) || empty($data['prenom']) || empty($data['matricule'])) {
                $this->sendError('Nom, prénom et matricule sont requis', 400);
                return;
            }

            // Vérifier si le matricule existe déjà
            $stmt = $this->conn->prepare("SELECT id FROM etudiants WHERE matricule = ?");
            $stmt->execute([$data['matricule']]);
            if ($stmt->fetch()) {
                $this->sendError('Un étudiant avec ce matricule existe déjà', 400);
                return;
            }

            // Insertion de l'étudiant
            $sql = "INSERT INTO etudiants (nom, prenom, matricule, sexe, date_naissance, lieu_naissance) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $data['nom'],
                $data['prenom'],
                $data['matricule'],
                $data['sexe'] ?? 'M',
                $data['date_naissance'] ?? null,
                $data['lieu_naissance'] ?? ''
            ]);

            $etudiant_id = $this->conn->lastInsertId();

            // Créer les entrées de pièces (toutes absentes par défaut - nécessitent un PDF pour être présentes)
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

            $stmt_pieces = $this->conn->prepare("INSERT INTO pieces (etudiant_id, piece_name, present, file_path, uploaded_at) VALUES (?, ?, 0, NULL, NULL)");
            foreach ($pieces_requises as $piece) {
                $stmt_pieces->execute([$etudiant_id, $piece]);
            }

            $this->sendResponse(['id' => $etudiant_id, 'message' => 'Étudiant créé avec succès'], 201);

        } catch (Exception $e) {
            $this->sendError('Erreur lors de la création de l\'étudiant: ' . $e->getMessage());
        }
    }

    // Mettre à jour un étudiant
    public function update($id) {
        try {
            parse_str(file_get_contents("php://input"), $data);

            // Validation des données
            if (empty($data['nom']) || empty($data['prenom']) || empty($data['matricule'])) {
                $this->sendError('Nom, prénom et matricule sont requis', 400);
                return;
            }

            // Vérifier si l'étudiant existe
            $stmt = $this->conn->prepare("SELECT id FROM etudiants WHERE id = ?");
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                $this->sendError('Étudiant non trouvé', 404);
                return;
            }

            // Vérifier si le matricule existe déjà (sauf pour cet étudiant)
            $stmt = $this->conn->prepare("SELECT id FROM etudiants WHERE matricule = ? AND id != ?");
            $stmt->execute([$data['matricule'], $id]);
            if ($stmt->fetch()) {
                $this->sendError('Un étudiant avec ce matricule existe déjà', 400);
                return;
            }

            // Mise à jour de l'étudiant
            $sql = "UPDATE etudiants SET nom = ?, prenom = ?, matricule = ?, sexe = ?, date_naissance = ?, lieu_naissance = ? WHERE id = ?";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $data['nom'],
                $data['prenom'],
                $data['matricule'],
                $data['sexe'] ?? 'M',
                $data['date_naissance'] ?? null,
                $data['lieu_naissance'] ?? '',
                $id
            ]);

            $this->sendResponse(['message' => 'Étudiant mis à jour avec succès']);

        } catch (Exception $e) {
            $this->sendError('Erreur lors de la mise à jour de l\'étudiant: ' . $e->getMessage());
        }
    }

    // Supprimer un étudiant
    public function delete($id) {
        try {
            // Vérifier si l'étudiant existe
            $stmt = $this->conn->prepare("SELECT id FROM etudiants WHERE id = ?");
            $stmt->execute([$id]);
            if (!$stmt->fetch()) {
                $this->sendError('Étudiant non trouvé', 404);
                return;
            }

            // Suppression de l'étudiant (les pièces seront supprimées automatiquement grâce à CASCADE)
            $sql = "DELETE FROM etudiants WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);

            $this->sendResponse(['message' => 'Étudiant supprimé avec succès']);

        } catch (Exception $e) {
            $this->sendError('Erreur lors de la suppression de l\'étudiant: ' . $e->getMessage());
        }
    }

    // Fonctions utilitaires
    public function sendResponse($data, $status = 200) {
        http_response_code($status);
        echo json_encode(['success' => true, 'data' => $data]);
        exit;
    }

    public function sendError($message, $status = 500) {
        http_response_code($status);
        echo json_encode(['success' => false, 'message' => $message]);
        exit;
    }
}

// --- Routage complet ---
$controller = new EtudiantController();
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

try {
    switch ($method) {
        case 'GET':
            $controller->getAll();
            break;
            
        case 'POST':
            $controller->create();
            break;
            
        case 'PUT':
            if (!$id) {
                $controller->sendError('ID requis pour la mise à jour', 400);
                break;
            }
            $controller->update($id);
            break;
            
        case 'DELETE':
            if (!$id) {
                $controller->sendError('ID requis pour la suppression', 400);
                break;
            }
            $controller->delete($id);
            break;
            
        default:
            $controller->sendError('Méthode non autorisée', 405);
            break;
    }
} catch (Exception $e) {
    $controller->sendError('Erreur serveur inattendue: ' . $e->getMessage(), 500);
}
?> 