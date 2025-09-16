<?php
/**
 * Configuration globale de l'application de diplomation
 * Fichier de configuration centralisé
 */

// Configuration de l'application
define('APP_NAME', 'Gestion des Dossiers de Diplomation');
define('APP_VERSION', '1.0.0');
define('APP_DESCRIPTION', 'Application de gestion des dossiers de diplomation - UY1 ICT-L1');
define('APP_AUTHOR', 'Université de Yaoundé I');

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'diplomation_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuration de l'API
define('API_BASE_URL', '/api/');
define('API_VERSION', 'v1');

// Configuration de sécurité
define('SECURE_COOKIES', false); // Mettre à true en production avec HTTPS
define('SESSION_TIMEOUT', 3600); // 1 heure
define('MAX_LOGIN_ATTEMPTS', 5);
define('PASSWORD_MIN_LENGTH', 8);

// Configuration des pièces requises
define('PIECES_REQUISES', [
    'Acte de naissance',
    'Relevé de notes L1',
    'Relevé de notes L2',
    'Relevé de notes L3',
    'Photo d\'identité',
    'Certificat de nationalité',
    'Attestation de réussite',
    'Fiche d\'inscription'
]);

// Configuration des messages
define('MESSAGES', [
    'success' => [
        'etudiant_added' => 'Étudiant ajouté avec succès',
        'etudiant_updated' => 'Étudiant mis à jour avec succès',
        'etudiant_deleted' => 'Étudiant supprimé avec succès',
        'piece_added' => 'Pièce ajoutée avec succès',
        'piece_removed' => 'Pièce retirée avec succès',
        'piece_updated' => 'Pièce mise à jour avec succès'
    ],
    'error' => [
        'database_connection' => 'Erreur de connexion à la base de données',
        'invalid_data' => 'Données invalides',
        'student_not_found' => 'Étudiant non trouvé',
        'piece_not_found' => 'Pièce non trouvée',
        'duplicate_matricule' => 'Un étudiant avec ce matricule existe déjà',
        'server_error' => 'Erreur serveur'
    ],
    'validation' => [
        'required_field' => 'Ce champ est requis',
        'invalid_email' => 'Adresse email invalide',
        'invalid_date' => 'Date invalide',
        'invalid_matricule' => 'Format de matricule invalide',
        'min_length' => 'Ce champ doit contenir au moins {min} caractères',
        'max_length' => 'Ce champ ne peut pas dépasser {max} caractères'
    ]
]);

// Configuration des formats
define('FORMATS', [
    'date' => 'Y-m-d',
    'datetime' => 'Y-m-d H:i:s',
    'display_date' => 'd/m/Y',
    'matricule_pattern' => '/^ICT\d{7}$/',
    'phone_pattern' => '/^(\+237|237)?[0-9]{9}$/'
]);

// Configuration des limites
define('LIMITS', [
    'max_students' => 1000,
    'max_pieces_per_student' => 20,
    'search_min_length' => 2,
    'pagination_per_page' => 20
]);

// Configuration des chemins
define('PATHS', [
    'root' => __DIR__,
    'api' => __DIR__ . '/api/',
    'assets' => __DIR__ . '/assets/',
    'config' => __DIR__ . '/api/config/',
    'logs' => __DIR__ . '/logs/'
]);

// Configuration de l'environnement
define('ENVIRONMENT', 'development'); // development, production, testing

// Configuration du débogage
define('DEBUG', ENVIRONMENT === 'development');
define('LOG_LEVEL', DEBUG ? 'DEBUG' : 'ERROR');

// Configuration des logs
define('LOGGING', [
    'enabled' => true,
    'file' => PATHS['logs'] . 'app.log',
    'max_size' => 10 * 1024 * 1024, // 10MB
    'max_files' => 5
]);

// Configuration des sessions
define('SESSION_CONFIG', [
    'name' => 'diplomation_session',
    'lifetime' => SESSION_TIMEOUT,
    'path' => '/',
    'domain' => '',
    'secure' => SECURE_COOKIES,
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Configuration des notifications
define('NOTIFICATIONS', [
    'auto_hide' => true,
    'hide_delay' => 5000, // 5 secondes
    'position' => 'top-right',
    'max_visible' => 5
]);

// Configuration de l'interface utilisateur
define('UI_CONFIG', [
    'theme' => 'default',
    'language' => 'fr',
    'timezone' => 'Africa/Douala',
    'currency' => 'XAF',
    'date_format' => 'd/m/Y',
    'time_format' => 'H:i'
]);

// Configuration des exports
define('EXPORT_CONFIG', [
    'csv_encoding' => 'UTF-8',
    'csv_delimiter' => ',',
    'pdf_orientation' => 'portrait',
    'pdf_format' => 'A4',
    'excel_format' => 'xlsx'
]);

// Fonction utilitaire pour obtenir la configuration
function getConfig($key, $default = null) {
    $keys = explode('.', $key);
    $value = null;
    
    switch ($keys[0]) {
        case 'messages':
            $value = MESSAGES;
            break;
        case 'formats':
            $value = FORMATS;
            break;
        case 'limits':
            $value = LIMITS;
            break;
        case 'paths':
            $value = PATHS;
            break;
        case 'logging':
            $value = LOGGING;
            break;
        case 'session':
            $value = SESSION_CONFIG;
            break;
        case 'notifications':
            $value = NOTIFICATIONS;
            break;
        case 'ui':
            $value = UI_CONFIG;
            break;
        case 'export':
            $value = EXPORT_CONFIG;
            break;
        default:
            return $default;
    }
    
    for ($i = 1; $i < count($keys); $i++) {
        if (isset($value[$keys[$i]])) {
            $value = $value[$keys[$i]];
        } else {
            return $default;
        }
    }
    
    return $value;
}

// Fonction utilitaire pour logger
function logMessage($level, $message, $context = []) {
    if (!LOGGING['enabled']) {
        return;
    }
    
    $logDir = dirname(LOGGING['file']);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[{$timestamp}] [{$level}] {$message}";
    
    if (!empty($context)) {
        $logEntry .= ' ' . json_encode($context);
    }
    
    $logEntry .= PHP_EOL;
    
    file_put_contents(LOGGING['file'], $logEntry, FILE_APPEND | LOCK_EX);
}

// Fonction utilitaire pour valider les données
function validateData($data, $rules) {
    $errors = [];
    
    foreach ($rules as $field => $rule) {
        $value = $data[$field] ?? null;
        
        if (strpos($rule, 'required') !== false && empty($value)) {
            $errors[$field] = getConfig('messages.validation.required_field');
            continue;
        }
        
        if (!empty($value)) {
            if (strpos($rule, 'email') !== false && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $errors[$field] = getConfig('messages.validation.invalid_email');
            }
            
            if (strpos($rule, 'date') !== false && !strtotime($value)) {
                $errors[$field] = getConfig('messages.validation.invalid_date');
            }
            
            if (strpos($rule, 'matricule') !== false && !preg_match(FORMATS['matricule_pattern'], $value)) {
                $errors[$field] = getConfig('messages.validation.invalid_matricule');
            }
            
            if (preg_match('/min:(\d+)/', $rule, $matches)) {
                $min = $matches[1];
                if (strlen($value) < $min) {
                    $errors[$field] = str_replace('{min}', $min, getConfig('messages.validation.min_length'));
                }
            }
            
            if (preg_match('/max:(\d+)/', $rule, $matches)) {
                $max = $matches[1];
                if (strlen($value) > $max) {
                    $errors[$field] = str_replace('{max}', $max, getConfig('messages.validation.max_length'));
                }
            }
        }
    }
    
    return $errors;
}

// Configuration des sessions si pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(SESSION_CONFIG);
    session_name(SESSION_CONFIG['name']);
    session_start();
}

// Configuration du fuseau horaire
date_default_timezone_set(UI_CONFIG['timezone']);

// Configuration des erreurs selon l'environnement
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Configuration des logs d'erreur
ini_set('log_errors', 1);
ini_set('error_log', LOGGING['file']);

// Fonction de nettoyage des logs
function cleanupLogs() {
    if (!LOGGING['enabled']) {
        return;
    }
    
    $logFile = LOGGING['file'];
    if (file_exists($logFile) && filesize($logFile) > LOGGING['max_size']) {
        $backupFile = $logFile . '.' . date('Y-m-d-H-i-s');
        rename($logFile, $backupFile);
        
        // Supprimer les anciens fichiers de log
        $logDir = dirname($logFile);
        $logFiles = glob($logDir . '/app.log.*');
        if (count($logFiles) > LOGGING['max_files']) {
            usort($logFiles, function($a, $b) {
                return filemtime($a) - filemtime($b);
            });
            
            $filesToDelete = array_slice($logFiles, 0, count($logFiles) - LOGGING['max_files']);
            foreach ($filesToDelete as $file) {
                unlink($file);
            }
        }
    }
}

// Nettoyage automatique des logs (une fois par jour)
if (!isset($_SESSION['last_log_cleanup']) || $_SESSION['last_log_cleanup'] < strtotime('-1 day')) {
    cleanupLogs();
    $_SESSION['last_log_cleanup'] = time();
}
?> 