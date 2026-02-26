<?php
session_start();

// --- CONFIGURATION LOCALE DIRECTE ---
$host = 'localhost';
$dbname = 'retraite_db'; // Vérifie que le nom est identique dans ton phpMyAdmin local
$user = 'root';
$pass = ''; // Par défaut vide sur WAMP/XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion locale : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Récupération des données
    $nom = strtoupper(trim($_POST['nom']));
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $age = intval($_POST['age']);
    $sexe = $_POST['sexe'];
    $pays = $_POST['pays'];

    // 2. VÉRIFICATION DE LA FORCE DU MOT DE PASSE
    $majuscule = preg_match('@[A-Z]@', $password);
    $minuscule = preg_match('@[a-z]@', $password);
    $chiffre    = preg_match('@[0-9]@', $password);
    $special    = preg_match('@[^\w]@', $password);

    if(!$majuscule || !$minuscule || !$chiffre || !$special || strlen($password) < 8) {
        echo "<script>
                alert('Mot de passe trop faible ! (8 car. min, 1 Maj, 1 Chiffre, 1 Spécial)');
                window.history.back();
              </script>";
        exit();
    }

    // 3. Hachage sécurisé
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    try {
        // Vérifier si l'utilisateur existe déjà localement
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        
        if ($check->rowCount() > 0) {
            echo "<script>alert('Cet email est déjà utilisé en local.'); window.history.back();</script>";
            exit();
        }

        // 4. Insertion SQL
        $sql = "INSERT INTO utilisateurs (nom, prenom, age, sexe, pays, email, mot_de_passe, statut) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'En attente')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $age, $sexe, $pays, $email, $hashed_password]);

        echo "<script>alert('Compte local créé avec succès !'); window.location.href='login.php';</script>";

    } catch (PDOException $e) {
        die("Erreur SQL locale : " . $e->getMessage());
    }
}
?>