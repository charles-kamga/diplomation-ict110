<?php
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

class PieceController {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    // Récupérer toutes les pièces d'un étudiant
    public function getByEtudiant($etudiant_id) {
        try {
            $sql = "SELECT piece_name, present, date_ajout 
                    FROM pieces 
                    WHERE etudiant_id = ? 
                    ORDER BY piece_name";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$etudiant_id]);
            $pieces = $stmt->fetchAll();

            return $this->sendResponse($pieces);
        } catch (Exception $e) {
            return $this->sendError('Erreur lors de la récupération des pièces: ' . $e->getMessage());
        }
    }

    // Basculement d'une pièce (ajouter/retirer)
    public function toggle() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                $input = $_POST;
            }

            // Validation des données
            if (empty($input['etudiant_id']) || empty($input['piece'])) {
                return $this->sendError('ID étudiant et nom de la pièce requis', 400);
            }

            $etudiant_id = $input['etudiant_id'];
            $piece_name = $input['piece'];

            // Vérifier si l'étudiant existe
            $stmt = $this->conn->prepare("SELECT id FROM etudiants WHERE id = ?");
            $stmt->execute([$etudiant_id]);
            if (!$stmt->fetch()) {
                return $this->sendError('Étudiant non trouvé', 404);
            }

            // Vérifier si la pièce existe pour cet étudiant
            $stmt = $this->conn->prepare("SELECT present FROM pieces WHERE etudiant_id = ? AND piece_name = ?");
            $stmt->execute([$etudiant_id, $piece_name]);
            $piece = $stmt->fetch();

            if ($piece) {
                // La pièce existe, on la bascule
                $new_status = !$piece['present'];
                $sql = "UPDATE pieces SET present = ?, date_ajout = CURRENT_TIMESTAMP WHERE etudiant_id = ? AND piece_name = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$new_status, $etudiant_id, $piece_name]);
            } else {
                // La pièce n'existe pas, on la crée
                $sql = "INSERT INTO pieces (etudiant_id, piece_name, present) VALUES (?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$etudiant_id, $piece_name, true]);
                $new_status = true;
            }

            return $this->sendResponse([
                'piece' => $piece_name,
                'present' => $new_status,
                'message' => $new_status ? 'Pièce ajoutée' : 'Pièce retirée'
            ]);

        } catch (Exception $e) {
            return $this->sendError('Erreur lors de la mise à jour de la pièce: ' . $e->getMessage());
        }
    }

    // Ajouter une pièce
    public function add() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                $input = $_POST;
            }

            // Validation des données
            if (empty($input['etudiant_id']) || empty($input['piece'])) {
                return $this->sendError('ID étudiant et nom de la pièce requis', 400);
            }

            $etudiant_id = $input['etudiant_id'];
            $piece_name = $input['piece'];

            // Vérifier si l'étudiant existe
            $stmt = $this->conn->prepare("SELECT id FROM etudiants WHERE id = ?");
            $stmt->execute([$etudiant_id]);
            if (!$stmt->fetch()) {
                return $this->sendError('Étudiant non trouvé', 404);
            }

            // Vérifier si la pièce existe déjà
            $stmt = $this->conn->prepare("SELECT id FROM pieces WHERE etudiant_id = ? AND piece_name = ?");
            $stmt->execute([$etudiant_id, $piece_name]);
            if ($stmt->fetch()) {
                return $this->sendError('Cette pièce existe déjà pour cet étudiant', 400);
            }

            // Ajouter la pièce
            $sql = "INSERT INTO pieces (etudiant_id, piece_name, present) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$etudiant_id, $piece_name, true]);

            return $this->sendResponse([
                'piece' => $piece_name,
                'message' => 'Pièce ajoutée avec succès'
            ]);

        } catch (Exception $e) {
            return $this->sendError('Erreur lors de l\'ajout de la pièce: ' . $e->getMessage());
        }
    }

    // Retirer une pièce
    public function remove() {
        try {
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                $input = $_POST;
            }

            // Validation des données
            if (empty($input['etudiant_id']) || empty($input['piece'])) {
                return $this->sendError('ID étudiant et nom de la pièce requis', 400);
            }

            $etudiant_id = $input['etudiant_id'];
            $piece_name = $input['piece'];

            // Vérifier si l'étudiant existe
            $stmt = $this->conn->prepare("SELECT id FROM etudiants WHERE id = ?");
            $stmt->execute([$etudiant_id]);
            if (!$stmt->fetch()) {
                return $this->sendError('Étudiant non trouvé', 404);
            }

            // Retirer la pièce (mettre à jour le statut)
            $sql = "UPDATE pieces SET present = 0 WHERE etudiant_id = ? AND piece_name = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$etudiant_id, $piece_name]);

            if ($stmt->rowCount() === 0) {
                return $this->sendError('Pièce non trouvée pour cet étudiant', 404);
            }

            return $this->sendResponse([
                'piece' => $piece_name,
                'message' => 'Pièce retirée avec succès'
            ]);

        } catch (Exception $e) {
            return $this->sendError('Erreur lors du retrait de la pièce: ' . $e->getMessage());
        }
    }

    // Récupérer les statistiques des pièces
    public function getStats() {
        try {
            $sql = "SELECT 
                        piece_name,
                        COUNT(*) as total,
                        SUM(CASE WHEN present = 1 THEN 1 ELSE 0 END) as presentes,
                        SUM(CASE WHEN present = 0 THEN 1 ELSE 0 END) as absentes
                    FROM pieces 
                    GROUP BY piece_name 
                    ORDER BY piece_name";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $stats = $stmt->fetchAll();

            return $this->sendResponse($stats);
        } catch (Exception $e) {
            return $this->sendError('Erreur lors de la récupération des statistiques: ' . $e->getMessage());
        }
    }

    // Récupérer la liste des pièces requises
    public function getPiecesRequises() {
        $pieces_requises = [
            'Acte de naissance',
            'Relevé de notes L1',
            'Relevé de notes L2',
            'Relevé de notes L3',
            'Certificat de nationalité',
            'Attestation de réussite'
        ];

        return $this->sendResponse($pieces_requises);
    }

    // Envoyer une réponse de succès
    private function sendResponse($data, $status = 200) {
        http_response_code($status);
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    // Envoyer une réponse d'erreur
    private function sendError($message, $status = 500, $errors = null) {
        http_response_code($status);
        echo json_encode([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ]);
    }
}

// Gestion des requêtes
$controller = new PieceController();
$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : null;
$etudiant_id = isset($_GET['etudiant_id']) ? $_GET['etudiant_id'] : null;

try {
    switch ($method) {
        case 'GET':
            if ($action === 'stats') {
                $controller->getStats();
            } elseif ($action === 'requises') {
                $controller->getPiecesRequises();
            } elseif ($etudiant_id) {
                $controller->getByEtudiant($etudiant_id);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Action ou ID étudiant requis']);
            }
            break;
            
        case 'POST':
            if ($action === 'add') {
                $controller->add();
            } elseif ($action === 'remove') {
                $controller->remove();
            } else {
                $controller->toggle();
            }
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur serveur: ' . $e->getMessage()]);
}
?> 