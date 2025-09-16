<?php
// --- Commandes de débogage pour afficher toutes les erreurs ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// --- Fin des commandes de débogage ---

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Gestion des requêtes OPTIONS (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config/database.php';

class PieceUploadController {
    private $conn;
    private $uploadDir = '../uploads/pieces/';
    private $maxFileSize = 10 * 1024 * 1024; // 10MB
    private $allowedTypes = ['application/pdf'];
 

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        
        // Créer le dossier d'upload s'il n'existe pas
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    // Upload d'un fichier PDF pour une pièce
    public function uploadPiece() {
        try {
            // Vérifier si un fichier a été uploadé
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                $this->sendError('Aucun fichier uploadé ou erreur lors de l\'upload', 400);
                return;
            }

            $file = $_FILES['file'];
            $etudiantId = $_POST['etudiant_id'] ?? null;
            $pieceName = $_POST['piece_name'] ?? null;

            // Validation du type de pièce
            if (!in_array($pieceName, $this->allowedPieces)) {
                $this->sendError('Type de pièce non autorisé. Les types autorisés sont: ' . implode(', ', $this->allowedPieces), 400);
                return;
            }

            // Validation des données
            if (!$etudiantId || !$pieceName) {
                $this->sendError('ID étudiant et nom de pièce requis', 400);
                return;
            }

            // Vérifier que l'étudiant existe
            $stmt = $this->conn->prepare("SELECT id FROM etudiants WHERE id = ?");
            $stmt->execute([$etudiantId]);
            if (!$stmt->fetch()) {
                $this->sendError('Étudiant non trouvé', 404);
                return;
            }

            // Validation du fichier
            $this->validateFile($file);

            // Générer un nom de fichier unique
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = $etudiantId . '_' . $this->sanitizeFileName($pieceName) . '_' . time() . '.' . $extension;
            $filePath = $this->uploadDir . $fileName;

            // Déplacer le fichier uploadé
            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                $this->sendError('Erreur lors du déplacement du fichier', 500);
                return;
            }

            // Mettre à jour la base de données - FORCER present = 1 quand un PDF est uploadé
            $sql = "UPDATE pieces SET present = 1, file_path = ?, uploaded_at = CURRENT_TIMESTAMP 
                    WHERE etudiant_id = ? AND piece_name = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$fileName, $etudiantId, $pieceName]);

            if ($stmt->rowCount() === 0) {
                // Si la pièce n'existe pas, la créer avec present = 1
                $sql = "INSERT INTO pieces (etudiant_id, piece_name, present, file_path, uploaded_at) 
                        VALUES (?, ?, 1, ?, CURRENT_TIMESTAMP)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$etudiantId, $pieceName, $fileName]);
            }

            $this->sendResponse([
                'message' => 'Fichier PDF uploadé et pièce marquée comme présente',
                'file_path' => $fileName
            ]);

        } catch (Exception $e) {
            $this->sendError('Erreur lors de l\'upload: ' . $e->getMessage());
        }
    }

    // Télécharger un fichier PDF
    public function downloadPiece($etudiantId, $pieceName) {
        try {
            $sql = "SELECT file_path FROM pieces WHERE etudiant_id = ? AND piece_name = ? AND present = 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$etudiantId, $pieceName]);
            $result = $stmt->fetch();

            if (!$result || !$result['file_path']) {
                $this->sendError('Fichier non trouvé', 404);
                return;
            }

            $filePath = $this->uploadDir . $result['file_path'];
            
            if (!file_exists($filePath)) {
                $this->sendError('Fichier physique non trouvé', 404);
                return;
            }

            // Envoyer le fichier
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
            header('Content-Length: ' . filesize($filePath));
            readfile($filePath);
            exit;

        } catch (Exception $e) {
            $this->sendError('Erreur lors du téléchargement: ' . $e->getMessage());
        }
    }

    // Supprimer un fichier PDF
    public function deletePiece($etudiantId, $pieceName) {
        try {
            // Récupérer le chemin du fichier
            $sql = "SELECT file_path FROM pieces WHERE etudiant_id = ? AND piece_name = ? AND present = 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$etudiantId, $pieceName]);
            $result = $stmt->fetch();

            if ($result && $result['file_path']) {
                $filePath = $this->uploadDir . $result['file_path'];
                
                // Supprimer le fichier physique
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Mettre à jour la base de données - FORCER present = 0 quand le PDF est supprimé
            $sql = "UPDATE pieces SET present = 0, file_path = NULL, uploaded_at = NULL 
                    WHERE etudiant_id = ? AND piece_name = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$etudiantId, $pieceName]);

            $this->sendResponse(['message' => 'Fichier PDF supprimé et pièce marquée comme absente']);

        } catch (Exception $e) {
            $this->sendError('Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    // Validation du fichier
    private function validateFile($file) {
        // Vérifier la taille
        if ($file['size'] > $this->maxFileSize) {
            throw new Exception('Le fichier est trop volumineux (max 10MB)');
        }

        // Vérifier le type MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedTypes)) {
            throw new Exception('Type de fichier non autorisé (PDF uniquement)');
        }

        // Vérifier l'extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($extension !== 'pdf') {
            throw new Exception('Extension de fichier non autorisée (PDF uniquement)');
        }
    }

    // Nettoyer le nom de fichier
    private function sanitizeFileName($fileName) {
        return preg_replace('/[^a-zA-Z0-9_-]/', '_', $fileName);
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

// --- Routage ---
$controller = new PieceUploadController();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'POST':
            $action = $_POST['action'] ?? 'upload';
            
            if ($action === 'upload') {
                $controller->uploadPiece();
            } elseif ($action === 'delete') {
                $etudiantId = $_POST['etudiant_id'] ?? null;
                $pieceName = $_POST['piece_name'] ?? null;
                
                if (!$etudiantId || !$pieceName) {
                    $controller->sendError('ID étudiant et nom de pièce requis', 400);
                }
                
                $controller->deletePiece($etudiantId, $pieceName);
            }
            break;
            
        case 'GET':
            $etudiantId = $_GET['etudiant_id'] ?? null;
            $pieceName = $_GET['piece_name'] ?? null;
            
            if (!$etudiantId || !$pieceName) {
                $controller->sendError('ID étudiant et nom de pièce requis', 400);
            }
            
            $controller->downloadPiece($etudiantId, $pieceName);
            break;
            
        default:
            $controller->sendError('Méthode non autorisée', 405);
            break;
    }
} catch (Exception $e) {
    $controller->sendError('Erreur serveur inattendue: ' . $e->getMessage(), 500);
}
?> 