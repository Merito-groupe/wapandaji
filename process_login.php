<?php
// process_login.php

// 1. Démarrage de la session
session_start();

// 2. Inclusion de la connexion (le chemin reste le même car app/ est à la racine)
require_once 'app/db.php';

// 3. Vérification de la méthode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $identifiant = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    // Redirection vers la ROUTE 'connexion' (sans .php)
    if (empty($identifiant) || empty($password_input)) {
        header("Location: connexion?error=empty");
        exit();
    }

    try {
        // 4. Recherche de l'utilisateur (PostgreSQL)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE mail = :id OR codeagent = :id LIMIT 1");
        $stmt->execute(['id' => $identifiant]);
        $user_data = $stmt->fetch();

        // 5. Vérification du mot de passe
        if ($user_data && password_verify($password_input, $user_data['password'])) {
            
            // Sécurité : régénération de session
            session_regenerate_id(true);

            // 6. Stockage des informations en session
            $_SESSION['admin_logged'] = true;
            $_SESSION['agent_code']   = $user_data['codeagent'];
            $_SESSION['agent_nom']    = $user_data['noms_complet'];
            $_SESSION['agent_mail']   = $user_data['mail'];

            // 7. Redirection vers le Dashboard
            // Puisque admin/ est un dossier réel à la racine, on pointe vers le fichier
            header("Location: admin/dashboard.php");
            exit();

        } else {
            // Échec : identifiants incorrects (Retour à la ROUTE connexion)
            header("Location: connexion?error=auth");
            exit();
        }

    } catch (PDOException $e) {
        error_log("Erreur Login : " . $e->getMessage());
        header("Location: connexion?error=server");
        exit();
    }

} else {
    // Accès direct sans POST
    header("Location: connexion");
    exit();
}