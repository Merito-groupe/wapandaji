<?php
session_start();
require_once '../app/db.php';

// 1. VERIFICATION DE LA SESSION
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) { 
    header("Location: /connexion"); 
    exit(); 
}

$message = "";

// 2. TRAITEMENT DU FORMULAIRE (SI POSTÉ)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification que le POST n'est pas vide (problème de taille de fichier)
    if (empty($_POST) && !empty($_SERVER['CONTENT_LENGTH'])) {
        $message = "<div class='bg-red-500 text-white p-4 rounded-xl mb-6'>Erreur : Le fichier est trop lourd pour le serveur.</div>";
    } else {
        $titre = trim($_POST['titre'] ?? '');
        $contenu = $_POST['contenu'] ?? ''; 
        $video_url = trim($_POST['video_url'] ?? '');
        $auteur_id = $_SESSION['agent_code'] ?? 'ADMIN';
        
        $type = 'actualite';
        if (!empty($video_url)) $type = 'video';
        if (!empty($_FILES['pdf_file']['name'])) $type = 'document';

        $image_path = null;
        $pdf_path = null;

        // Dossiers d'upload (création si inexistants)
        if (!is_dir('../public/uploads/img/')) mkdir('../public/uploads/img/', 0777, true);
        if (!is_dir('../public/uploads/pdf/')) mkdir('../public/uploads/pdf/', 0777, true);

        // Upload Image
        if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
            $img_name = time() . '_' . preg_replace("/[^a-zA-Z0-除去]/", "_", basename($_FILES['image']['name']));
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../public/uploads/img/' . $img_name)) {
                $image_path = 'public/uploads/img/' . $img_name;
            }
        }

        // Upload PDF
        if (!empty($_FILES['pdf_file']['name']) && $_FILES['pdf_file']['error'] === 0) {
            $pdf_name = time() . '_' . preg_replace("/[^a-zA-Z0-9]/", "_", basename($_FILES['pdf_file']['name'])) . ".pdf";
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
            $message = "<div class='bg-red-500 text-white p-4 rounded-xl mb-6'>Erreur Base de données : " . $e->getMessage() . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Publication | Wapandaji</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        .ql-container { border-bottom-left-radius: 1.5rem; border-bottom-right-radius: 1.5rem; font-size: 1rem; height: 350px; }
        .ql-toolbar { border-top-left-radius: 1.5rem; border-top-right-radius: 1.5rem; background: #f8fafc; border-color: #f1f5f9!important; }
        .ql-editor.ql-blank::before { color: #94a3b8; font-style: normal; }
    </style>
</head>
<body class="bg-[#f8fafc] flex min-h-screen">

    <?php include '../views/components/sidebar_admin.php'; ?>

    <main class="flex-grow p-8">
        <div class="max-w-6xl mx-auto">
            
            <?php echo $message; ?>

            <form id="pub-form" action="" method="POST" enctype="multipart/form-data" class="flex flex-col lg:flex-row gap-8">
                
                <div class="lg:w-2/3 space-y-6">
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                        <label class="block text-xs font-black uppercase text-gray-400 mb-2 tracking-widest">Titre de l'actualité</label>
                        <input type="text" name="titre" id="titre_field" required 
                               class="w-full text-2xl font-bold border-b-2 border-gray-100 focus:border-[#b54d03] outline-none pb-2 mb-8 transition-colors" 
                               placeholder="Entrez le titre ici...">

                        <label class="block text-xs font-black uppercase text-gray-400 mb-2 tracking-widest">Corps de l'article</label>
                        <div id="editor" class="bg-gray-50 border-none"></div>
                        <input type="hidden" name="contenu" id="contenu_html">
                    </div>
                </div>

                <div class="lg:w-1/3 space-y-6">
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm sticky top-8">
                        <button type="button" onclick="openPreview()" class="w-full py-4 bg-[#b54d03] text-white font-black rounded-2xl shadow-lg hover:bg-black transition-all duration-300 mb-4">
                            <i class="fas fa-eye mr-2"></i> PRÉVISUALISER
                        </button>

                        <div class="mt-8 space-y-5">
                            <h3 class="text-xs font-black uppercase text-gray-400 border-b pb-2 tracking-widest">Médias & Documents</h3>
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase">Image de couverture</label>
                                <input type="file" name="image" id="image_input" accept="image/*" class="w-full mt-1 text-xs">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase">Lien YouTube</label>
                                <input type="url" name="video_url" id="video_field" class="w-full mt-1 p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm" placeholder="https://youtube.com/...">
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase">Fichier PDF</label>
                                <input type="file" name="pdf_file" accept=".pdf" class="w-full mt-1 text-xs">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <div id="previewModal" class="fixed inset-0 z-[100] hidden overflow-y-auto bg-black/80 backdrop-blur-sm p-4">
        <div class="max-w-4xl mx-auto bg-white rounded-3xl overflow-hidden my-10 shadow-2xl animate-in fade-in zoom-in duration-300">
            <div class="p-6 border-b flex justify-between items-center bg-gray-50">
                <h3 class="font-black uppercase text-gray-400 text-xs tracking-widest">Aperçu du rendu final</h3>
                <button onclick="closePreview()" class="text-gray-400 hover:text-red-500 transition-colors"><i class="fas fa-times fa-lg"></i></button>
            </div>
            <div class="p-10">
                <h1 id="previewTitle" class="text-4xl font-black text-gray-900 mb-6 leading-tight"></h1>
                <div id="previewBody" class="prose prose-slate max-w-none text-gray-700 leading-relaxed"></div>
            </div>
            <div class="p-6 bg-gray-50 border-t flex flex-col sm:flex-row gap-4">
                <button onclick="closePreview()" class="flex-1 py-4 bg-gray-200 text-gray-600 font-black rounded-2xl hover:bg-gray-300 transition-all uppercase text-sm">Modifier</button>
                <button onclick="confirmSubmit()" id="finalSubmitBtn" class="flex-1 py-4 bg-[#62b647] text-white font-black rounded-2xl hover:bg-[#b54d03] transition-all uppercase text-sm shadow-xl shadow-green-900/20">
                    Confirmer et Publier <i class="fas fa-check-circle ml-2"></i>
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        var quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Racontez votre histoire...',
            modules: { toolbar: [['bold', 'italic'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean']] }
        });

        const modal = document.getElementById('previewModal');

        function openPreview() {
            const titre = document.getElementById('titre_field').value;
            if (!titre || quill.getText().trim().length === 0) {
                alert("Le titre et le contenu sont obligatoires.");
                return;
            }
            document.getElementById('previewTitle').innerText = titre;
            document.getElementById('previewBody').innerHTML = quill.root.innerHTML;
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closePreview() {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function confirmSubmit() {
            const btn = document.getElementById('finalSubmitBtn');
            document.getElementById('contenu_html').value = quill.root.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> ENVOI...';
            btn.disabled = true;
            
            document.getElementById('pub-form').submit();
        }
    </script>
</body>
</html>