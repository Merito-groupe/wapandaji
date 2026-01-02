<?php
session_start();
require_once 'app/db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Nettoyage et récupération
    // strip_tags et htmlspecialchars protègent contre les failles XSS
    $nom     = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email    = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $sujet   = htmlspecialchars(strip_tags(trim($_POST['subject'])));
    $message  = htmlspecialchars(strip_tags(trim($_POST['message'])));

    // 2. Vérifications de base
    if (empty($nom) || empty($email) || empty($message)) {
        $_SESSION['contact_error'] = "Veuillez remplir les champs obligatoires (Nom, Email, Message).";
        header("Location: index.php?url=contact");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['contact_error'] = "L'adresse email n'est pas valide.";
        header("Location: index.php?url=contact");
        exit;
    }

    try {
        // 3. Insertion SQL sécurisée avec PDO
        $sql = "INSERT INTO messages_contact (nom, email, sujet, message) 
                VALUES (:nom, :email, :sujet, :message)";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            ':nom'     => $nom,
            ':email'    => $email,
            ':sujet'   => $sujet,
            ':message'  => $message
        ]);

        // 4. Message de confirmation
        $_SESSION['contact_success'] = "Merci $nom, votre message a bien été enregistré dans nos archives.";
        
    } catch (PDOException $e) {
        // Enregistrement de l'erreur dans les logs du serveur
        error_log("Erreur Postgres : " . $e->getMessage());
        $_SESSION['contact_error'] = "Désolé, une erreur technique est survenue. Veuillez réessayer plus tard.";
    }

    header("Location: index.php?url=contact");
    exit;

} else {
    header("Location: index.php?url=contact");
    exit;
}