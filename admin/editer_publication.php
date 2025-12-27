<?php
session_start();
require_once '../app/db.php';

if (!isset($_SESSION['admin_logged'])) { header("Location: /connexion"); exit(); }

$message = "";
$id = $_GET['id'] ?? null;

if (!$id) { header("Location: publications.php"); exit(); }

// 1. RÉCUPÉRER LES DONNÉES ACTUELLES
$stmt = $pdo->prepare("SELECT * FROM publications WHERE id = ?");
$stmt->execute([$id]);
$pub = $stmt->fetch();

if (!$pub) { die("Publication introuvable."); }

// 2. TRAITEMENT DE LA MISE À JOUR (SI POSTÉ)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $contenu = $_POST['contenu'] ?? ''; 
    $video_url = trim($_POST['video_url'] ?? '');
    
    // Garder les anciens chemins par défaut
    $image_path = $pub['image_couverture'];
    $pdf_path = $pub['fichier_pdf'];

    // Mise à jour Image si nouveau fichier
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {
        $img_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES['image']['name']));
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../public/uploads/img/' . $img_name)) {
            $image_path = 'public/uploads/img/' . $img_name;
        }
    }

    // Mise à jour PDF si nouveau fichier
    if (!empty($_FILES['pdf_file']['name']) && $_FILES['pdf_file']['error'] === 0) {
        $pdf_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES['pdf_file']['name']));
        if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], '../public/uploads/pdf/' . $pdf_name)) {
            $pdf_path = 'public/uploads/pdf/' . $pdf_name;
        }
    }

    try {
        $sql = "UPDATE publications SET titre = :titre, contenu = :contenu, image_couverture = :img, fichier_pdf = :pdf, video_url = :video WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'   => $titre,
            ':contenu' => $contenu,
            ':img'     => $image_path,
            ':pdf'     => $pdf_path,
            ':video'   => $video_url,
            ':id'      => $id
        ]);

        header("Location: publications.php?updated=1");
        exit();
    } catch (PDOException $e) {
        $message = "<div class='bg-red-500 text-white p-4 rounded-xl mb-6'>Erreur : " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la Publication | Wapandaji</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <style>
        .ql-container { border-bottom-left-radius: 1.5rem; border-bottom-right-radius: 1.5rem; font-size: 1rem; height: 350px; }
        .ql-toolbar { border-top-left-radius: 1.5rem; border-top-right-radius: 1.5rem; background: #f8fafc; }
    </style>
</head>
<body class="bg-[#f8fafc] flex min-h-screen">

    <?php include '../views/components/sidebar_admin.php'; ?>

    <main class="flex-grow p-8">
        <div class="max-w-6xl mx-auto">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tighter">Modifier l'article</h1>
                <a href="publications.php" class="text-gray-400 hover:text-black font-bold text-sm transition-colors">ANNULER</a>
            </div>

            <?php echo $message; ?>

            <form id="pub-form" action="" method="POST" enctype="multipart/form-data" class="flex flex-col lg:flex-row gap-8">
                
                <div class="lg:w-2/3 space-y-6">
                    <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm">
                        <label class="block text-xs font-black uppercase text-gray-400 mb-2 tracking-widest">Titre</label>
                        <input type="text" name="titre" id="titre_field" required 
                               value="<?= htmlspecialchars($pub['titre']) ?>"
                               class="w-full text-2xl font-bold border-b-2 border-gray-100 focus:border-[#b54d03] outline-none pb-2 mb-8">

                        <label class="block text-xs font-black uppercase text-gray-400 mb-2 tracking-widest">Contenu</label>
                        <div id="editor" class="bg-gray-50"></div>
                        <input type="hidden" name="contenu" id="contenu_html">
                    </div>
                </div>

                <div class="lg:w-1/3 space-y-6">
                    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm sticky top-8">
                        <button type="button" onclick="openPreview()" class="w-full py-4 bg-[#b54d03] text-white font-black rounded-2xl shadow-lg hover:bg-black transition-all duration-300 mb-4 uppercase text-sm">
                             Prévisualiser les changements
                        </button>

                        <div class="mt-8 space-y-5">
                            <h3 class="text-xs font-black uppercase text-gray-400 border-b pb-2 tracking-widest">Médias actuels</h3>
                            
                            <?php if($pub['image_couverture']): ?>
                                <div class="relative group rounded-xl overflow-hidden mb-2">
                                    <img src="../<?= $pub['image_couverture'] ?>" class="w-full h-32 object-cover opacity-80">
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/40 text-white text-[10px] font-bold uppercase">Image Actuelle</div>
                                </div>
                            <?php endif; ?>

                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase">Remplacer l'image</label>
                                <input type="file" name="image" accept="image/*" class="w-full mt-1 text-xs">
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase">Lien YouTube</label>
                                <input type="url" name="video_url" id="video_field" value="<?= htmlspecialchars($pub['video_url'] ?? '') ?>" class="w-full mt-1 p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm">
                            </div>

                            <div>
                                <label class="text-[10px] font-black text-gray-400 uppercase">Remplacer le PDF (<?= $pub['fichier_pdf'] ? 'Présent' : 'Aucun' ?>)</label>
                                <input type="file" name="pdf_file" accept=".pdf" class="w-full mt-1 text-xs">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <div id="previewModal" class="fixed inset-0 z-[100] hidden overflow-y-auto bg-black/80 backdrop-blur-sm p-4">
        <div class="max-w-4xl mx-auto bg-white rounded-3xl overflow-hidden my-10 shadow-2xl">
            <div class="p-6 border-b flex justify-between items-center bg-gray-50">
                <h3 class="font-black uppercase text-gray-400 text-xs tracking-widest">Aperçu avant mise à jour</h3>
                <button onclick="closePreview()" class="text-gray-400 hover:text-red-500"><i class="fas fa-times fa-lg"></i></button>
            </div>
            <div class="p-10">
                <h1 id="previewTitle" class="text-4xl font-black text-gray-900 mb-6 leading-tight"></h1>
                <div id="previewBody" class="prose prose-slate max-w-none text-gray-700 leading-relaxed"></div>
            </div>
            <div class="p-6 bg-gray-50 border-t flex flex-col sm:flex-row gap-4">
                <button onclick="closePreview()" class="flex-1 py-4 bg-gray-200 text-gray-600 font-black rounded-2xl uppercase text-sm">Retour</button>
                <button onclick="confirmSubmit()" id="finalSubmitBtn" class="flex-1 py-4 bg-[#62b647] text-white font-black rounded-2xl hover:bg-[#b54d03] transition-all uppercase text-sm">
                    Sauvegarder les modifications <i class="fas fa-save ml-2"></i>
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    <script>
        // Initialisation avec les données de la DB
        var quill = new Quill('#editor', {
            theme: 'snow',
            modules: { toolbar: [['bold', 'italic'], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean']] }
        });

        // INJECTION DU CONTENU EXISTANT DANS QUILL
        quill.root.innerHTML = `<?= $pub['contenu'] ?>`;

        const modal = document.getElementById('previewModal');

        function openPreview() {
            document.getElementById('previewTitle').innerText = document.getElementById('titre_field').value;
            document.getElementById('previewBody').innerHTML = quill.root.innerHTML;
            modal.classList.remove('hidden');
        }

        function closePreview() { modal.classList.add('hidden'); }

        function confirmSubmit() {
            document.getElementById('contenu_html').value = quill.root.innerHTML;
            document.getElementById('pub-form').submit();
        }
    </script>
</body>
</html>