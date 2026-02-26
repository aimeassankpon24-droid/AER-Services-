<?php
session_start();
$host = 'localhost'; $dbname = 'retraite_db'; $user = 'root'; $pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['kyc_file'])) {
        $user_id = $_SESSION['user_id'];
        $type_doc = $_POST['type_doc'];
        
        $folder = "uploads/";
        // On donne un nom unique au fichier pour éviter les doublons
        $file_name = time() . "_" . basename($_FILES["kyc_file"]["name"]);
        $target_path = $folder . $file_name;

        if (move_uploaded_file($_FILES["kyc_file"]["tmp_name"], $target_path)) {
            // Insertion dans la base de données
            $sql = "INSERT INTO documents_kyc (user_id, type_doc, nom_fichier, statut) VALUES (?, ?, ?, 'En attente')";
            $stmt = $pdo->prepare($sql);
            
            if ($stmt->execute([$user_id, $type_doc, $file_name])) {
                echo "<script>alert('Réussite : Votre document a été enregistré !'); window.location.href='dashboard.php';</script>";
            }
        } else {
            echo "Erreur lors du téléchargement. Vérifiez que le dossier 'uploads' existe.";
        }
    }
} catch (PDOException $e) { die("Erreur : " . $e->getMessage()); }
?>