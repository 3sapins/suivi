<?php
// ═══════════════════════════════════════════════════════════
// PSPS Réseau Santé — Configuration
// À MODIFIER avec vos identifiants Infomaniak
// ═══════════════════════════════════════════════════════════

define('DB_HOST', 'localhost');
define('DB_NAME', 'votre_base_psps');      // Nom de votre BD Infomaniak
define('DB_USER', 'votre_user_bd');        // Utilisateur BD Infomaniak
define('DB_PASS', 'votre_mot_de_passe');   // Mot de passe BD
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'PSPS Réseau Santé');
define('APP_SCHOOL', 'Collège des Trois-Sapins');
define('SESSION_LIFETIME', 28800); // 8 heures

define('TIMEZONE', 'Europe/Zurich');
date_default_timezone_set(TIMEZONE);

// Connexion PDO
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

// Démarrer la session de façon sécurisée
function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

// Vérifier si l'utilisateur est connecté
function requireAuth(): array {
    startSession();
    if (empty($_SESSION['user'])) {
        if (isApiRequest()) {
            jsonError('Non authentifié', 401);
        }
        header('Location: index.php');
        exit;
    }
    return $_SESSION['user'];
}

// Vérifier le rôle
function hasRole(string $role, array $allowed): bool {
    return in_array($role, $allowed);
}

// Réponse JSON
function jsonOk(mixed $data = null): void {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'data' => $data]);
    exit;
}
function jsonError(string $msg, int $code = 400): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}
function isApiRequest(): bool {
    return !empty($_SERVER['HTTP_ACCEPT']) &&
           strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;
}

// Visibilité selon le rôle
function canSeeNote(string $noteType, string $role): bool {
    return match($noteType) {
        'psy'     => in_array($role, ['psy']),
        'inf'     => in_array($role, ['infirmiere']),
        'doyen'   => in_array($role, ['doyen']),
        default   => false,
    };
}
function canSeeJournalEntry(array $entry, string $role): bool {
    if ($entry['confidentiel_psy'] && !in_array($role, ['psy']))         return false;
    if ($entry['confidentiel_inf'] && !in_array($role, ['infirmiere']))  return false;
    if ($entry['confidentiel_doy'] && !in_array($role, ['doyen']))       return false;
    if ($entry['cache_enseignant'] && $role === 'enseignant')            return false;
    return true;
}
