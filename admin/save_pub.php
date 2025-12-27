<?php
session_start();
require_once '../app/db.php';

// Debug : Si vous avez encore l'erreur, décommentez les 2 lignes suivantes pour voir le problème
// print_r($_POST); 
// die();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST)) {
    
    $titre = trim($_POST['titre'] ?? '');
    $contenu = $_POST['contenu'] ?? ''; 
    $video_url = trim($_POST['video_url'] ?? '');
    $auteur_id = $_SESSION['agent_code'] ?? 'ADMIN';
    
    // Déterminer le type
    $type = 'actualite';
    if (!empty($video_url)) $type = 'video';
    if (!empty($_FILES['pdf_file']['name'])) $type = 'document';

    // Chemins d'upload
    $image_path = null;
    $pdf_path = null;

    // Traitement Image
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../public/uploads/img/' . $img_name)) {
            $image_path = 'public/uploads/img/' . $img_name;
        }
    }

    // Traitement PDF
    if (!empty($_FILES['pdf_file']['name']) && $_FILES['pdf_file']['error'] === 0) {
        $pdf_name = time() . '_' . basename($_FILES['pdf_file']['name']);
        if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], '../public/uploads/pdf/' . $pdf_name)) {
            $pdf_path = 'public/uploads/pdf/' . $pdf_name;
        }
    }

    try {
        $sql = "INSERT INTO publications (titre, contenu, image_couverture, type_contenu, fichier_pdf, video_url, auteur_id) 
                VALUES (:titre, :contenu, :img, :type, :pdf, :video, :auteur)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'   => $titre,
            ':contenu' => $contenu,
            ':img'     => $image_path,
            ':type'    => $type,
            ':pdf'     => $pdf_path,
            ':video'   => $video_url,
            ':auteur'  => $auteur_id
        ]);

        header("Location: publications.php?success=1");
        exit();

    } catch (PDOException $e) {
        die("Erreur Base de données : " . $e->getMessage());
    }
} else {
    // Si on arrive ici, c'est que le serveur a reçu un POST vide
    die("Erreur : Aucune donnée reçue. Vérifiez que la taille de vos fichiers n'est pas trop grande.");
}