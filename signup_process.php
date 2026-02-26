<?php
// 1. CONNEXION
$host = 'localhost'; $dbname = 'retraite_db'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) { die("Erreur BDD : " . $e->getMessage()); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. RÉCUPÉRATION (Nettoyage des espaces)
    $nom = strtoupper(trim($_POST['nom']));
    $prenom = ucfirst(strtolower(trim($_POST['prenom'])));
    $email = trim($_POST['email']);
    $sexe = $_POST['sexe'];
    $age = (int)$_POST['age'];
    $pays = $_POST['pays'];
    $password = $_POST['password'];

    // 3. RESTRICTION MOT DE PASSE SOLIDE (Serveur)
    if (!preg_match('/^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
        die("Erreur : Le mot de passe doit faire 8 caractères minimum, avec 1 Majuscule, 1 Chiffre et 1 Symbole.");
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        // 4. INSERTION (Attention à l'ordre des colonnes !)
        $sql = "INSERT INTO utilisateurs (nom, prenom, email, sexe, age, pays, mot_de_passe, statut) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'En attente')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $email, $sexe, $age, $pays, $hash]);

        header("Location: login.php?status=success");
        exit();
    } catch (PDOException $e) {
        die("Erreur technique : " . $e->getMessage());
    }
}
?>