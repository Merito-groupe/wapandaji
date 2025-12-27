<?php
session_start();
require_once '../app/db.php';

// 1. Vérification de sécurité
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header("Location: /connexion");
    exit();
}

// 2. Vérification de l'ID
$id = $_GET['id'] ?? null;

if ($id) {
    try {
        // 3. Récupérer les chemins des fichiers avant de supprimer la ligne
        $stmt = $pdo->prepare("SELECT image_couverture, fichier_pdf FROM publications WHERE id = ?");
        $stmt->execute([$id]);
        $pub = $stmt->fetch();

        if ($pub) {
            // 4. Suppression des fichiers physiques sur le serveur
            // On ajoute ../ car le chemin en BD est "public/uploads/..."
            
            if (!empty($pub['image_couverture'])) {
                $file_to_delete = '../' . $pub['image_couverture'];
                if (file_exists($file_to_delete)) {
                    unlink($file_to_delete); // Supprime l'image
                }
            }

            if (!empty($pub['fichier_pdf'])) {
                $pdf_to_delete = '../' . $pub['fichier_pdf'];
                if (file_exists($pdf_to_delete)) {
                    unlink($pdf_to_delete); // Supprime le PDF
                }
            }

            // 5. Suppression de la ligne dans la base de données
            $delete = $pdo->prepare("DELETE FROM publications WHERE id = ?");
            $delete->execute([$id]);

            // Redirection avec succès
            header("Location: publications.php?deleted=1");
            exit();
        } else {
            die("Publication introuvable.");
        }

    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    header("Location: publications.php");
    exit();
}