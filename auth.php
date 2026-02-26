<?php
session_start();

// 1. CONNEXION BDD LOCALE
$host = 'localhost'; 
$dbname = 'retraite_db'; 
$user = 'root'; 
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// 2. TRAITEMENT
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // On cherche l'utilisateur par son email
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 3. VÉRIFICATION
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            // SUCCÈS : On crée la session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            
            header("Location: dashboard.php");
            exit();
        } else {
            // ÉCHEC : Message d'erreur
            echo "<script>
                    alert('Email ou mot de passe incorrect. Vérifiez que vous avez bien créé un compte avec la page register.php'); 
                    window.location.href='login.php';
                  </script>";
        }
    } catch (PDOException $e) {
        die("Erreur SQL : " . $e->getMessage());
    }
}