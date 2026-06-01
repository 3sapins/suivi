<?php
require_once 'config.php';
startSession();
// Si déjà connecté → app
if (!empty($_SESSION['user'])) {
    header('Location: app.php');
    exit;
}
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>PSPS Réseau Santé — Connexion</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&display=swap');
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:linear-gradient(135deg,#1a4a6b 0%,#2d5a3d 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.card{background:#fff;border-radius:18px;padding:40px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,.25)}
.logo{text-align:center;margin-bottom:28px}
.logo .school{font-size:11px;color:#9c9a92;text-transform:uppercase;letter-spacing:.1em;font-weight:600;margin-bottom:6px}
.logo h1{font-size:24px;font-weight:700;color:#1a1916;margin-bottom:4px}
.logo .sub{font-size:13px;color:#6b6860}
.logo-icon{width:52px;height:52px;background:linear-gradient(135deg,#1a4a6b,#2d5a3d);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;margin:0 auto 12px}
.field{margin-bottom:16px}
label{display:block;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:#6b6860;margin-bottom:6px}
input{width:100%;padding:11px 14px;border:1.5px solid #e2e0d8;border-radius:9px;font-size:14px;font-family:'DM Sans',sans-serif;color:#1a1916;outline:none;transition:border-color .15s}
input:focus{border-color:#2d5a3d}
.btn-login{width:100%;padding:13px;background:#2d5a3d;color:#fff;border:none;border-radius:9px;font-size:15px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:background .15s;margin-top:8px}
.btn-login:hover{background:#234d33}
.error{background:#fde8e8;border:1px solid #f0b0b0;border-radius:8px;padding:10px 14px;font-size:13px;color:#8b1a1a;margin-bottom:16px}
.footer{text-align:center;margin-top:20px;font-size:11px;color:#9c9a92}
.divider{height:1px;background:#e2e0d8;margin:20px 0}
.roles-hint{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-top:4px}
.role-chip{font-size:11px;padding:4px 8px;border-radius:6px;text-align:center;font-weight:500}
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <div class="logo-icon">🏫</div>
    <div class="school"><?= htmlspecialchars(APP_SCHOOL) ?></div>
    <h1><?= htmlspecialchars(APP_NAME) ?></h1>
    <div class="sub">Suivi des situations élèves</div>
  </div>
  <?php if ($error): ?>
  <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>
  <form method="POST" action="auth.php">
    <input type="hidden" name="action" value="login">
    <div class="field">
      <label for="login">Identifiant</label>
      <input type="text" id="login" name="login" placeholder="prenom.nom" autocomplete="username" required autofocus>
    </div>
    <div class="field">
      <label for="password">Mot de passe</label>
      <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
    </div>
    <button type="submit" class="btn-login">Se connecter →</button>
  </form>
  <div class="divider"></div>
  <div class="footer">
    Accès réservé aux membres du Réseau Santé<br>
    En cas de problème : contactez l'administrateur
  </div>
</div>
</body>
</html>
