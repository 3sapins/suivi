<?php
// ═══════════════════════════════════════════════════════════
// PSPS — Authentification
// ═══════════════════════════════════════════════════════════
require_once 'config.php';
startSession();

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$login || !$password) {
        $_SESSION['login_error'] = 'Identifiants manquants.';
        header('Location: index.php');
        exit;
    }
    try {
        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE login = ? AND actif = 1");
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'      => $user['id'],
                'nom'     => $user['nom'],
                'prenom'  => $user['prenom'],
                'login'   => $user['login'],
                'email'   => $user['email'],
                'role'    => $user['role'],
                'nom_complet' => $user['prenom'].' '.$user['nom'],
            ];
            unset($_SESSION['login_error']);
            header('Location: app.php');
        } else {
            $_SESSION['login_error'] = 'Identifiant ou mot de passe incorrect.';
            header('Location: index.php');
        }
    } catch (Exception $e) {
        $_SESSION['login_error'] = 'Erreur de connexion à la base de données.';
        header('Location: index.php');
    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

header('Location: index.php');
exit;
