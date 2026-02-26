<?php
session_start();
$host = 'localhost'; $dbname = 'retraite_db'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div style='text-align:center; padding:20px; font-family:sans-serif;'>
            <h2>Erreur de connexion locale</h2>
            <p>Vérifie que WAMP/XAMPP est bien lancé et que la base <b>$dbname</b> existe.</p>
         </div>");
}
if (isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | AER Retraite</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; }
        .login-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { background: white; width: 100%; max-width: 450px; padding: 40px; border-radius: 24px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); border: 1px solid #f1f5f9; }

        /* Boutons de langue */
        .lang-switcher { display: flex; justify-content: flex-end; gap: 6px; margin-bottom: 20px; }
        .lang-btn { background: none; border: 1.5px solid #e2e8f0; color: #64748b; padding: 4px 8px; border-radius: 50px; cursor: pointer; font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; transition: all 0.2s; }
        .lang-btn:hover { border-color: #2563eb; color: #2563eb; }
        .lang-btn.active { background: #2563eb; border-color: #2563eb; color: white; }

        .login-header { text-align: center; margin-bottom: 30px; }
        .badge { background: #eff6ff; color: #2563eb; padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 800; }
        h1 { font-size: 1.8rem; margin-top: 15px; }
        h1 span { color: #2563eb; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 700; font-size: 0.9rem; margin-bottom: 8px; }
        input { width: 100%; padding: 14px; border: 1.5px solid #e2e8f0; border-radius: 12px; background: #f8fafc; font-size: 1rem; transition: 0.3s; }
        input:focus { outline: none; border-color: #2563eb; background: white; }
        .btn-login { width: 100%; padding: 16px; background: #0f172a; color: white; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; margin-bottom: 20px; transition: 0.3s; }
        .btn-login:hover { background: #1e293b; transform: translateY(-2px); }
        .btn-register { display: block; width: 100%; padding: 14px; background: white; color: #2563eb; border: 2px solid #2563eb; border-radius: 12px; font-weight: 700; text-align: center; text-decoration: none; transition: 0.3s; }
        .btn-register:hover { background: #eff6ff; }
        .separator { text-align: center; margin: 20px 0; color: #94a3b8; font-size: 0.8rem; font-weight: 600; }
        .contact-link { text-align: center; margin-top: 20px; font-size: 0.9rem; color: #64748b; }
        .contact-link a { color: #0f172a; font-weight: 700; text-decoration: underline; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">

        <div class="lang-switcher">
            <button class="lang-btn" data-lang="fr" onclick="setLang('fr')">🇫🇷 FR</button>
            <button class="lang-btn" data-lang="en" onclick="setLang('en')">🇬🇧 EN</button>
            <button class="lang-btn" data-lang="de" onclick="setLang('de')">🇩🇪 DE</button>
            <button class="lang-btn" data-lang="it" onclick="setLang('it')">🇮🇹 IT</button>
            <button class="lang-btn" data-lang="es" onclick="setLang('es')">🇪🇸 ES</button>
        </div>

        <div class="login-header">
            <span class="badge" data-i18n="login_badge">ACCÈS SÉCURISÉ</span>
            <h1>
                <span data-i18n="login_title">Bon retour</span>
                <span data-i18n="login_title_span"> parmi nous</span>
            </h1>
        </div>

        <form action="auth.php" method="POST">
            <div class="form-group">
                <label data-i18n="label_email">Email</label>
                <input type="email" name="email" data-i18n-placeholder="placeholder_email" placeholder="votre@email.com" required>
            </div>
            <div class="form-group">
                <label data-i18n="label_password">Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login" data-i18n="btn_login">Se connecter</button>
        </form>

        <div class="separator" data-i18n="separator">OU</div>
        <a href="register.php" class="btn-register" data-i18n="btn_register">S'inscrire maintenant</a>
        <div class="contact-link">
            <a href="accueil.html" data-i18n="link_home">Retourner à l'accueil</a>
        </div>

    </div>
</div>
<script src="i18n-persist.js"></script>
<script src="i18nlogin.js"></script>
</body>
</html>
