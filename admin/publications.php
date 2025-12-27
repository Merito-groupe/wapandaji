<?php
session_start();
if (!isset($_SESSION['admin_logged'])) {
    header("Location: /connexion");
    exit();
}
require_once '../app/db.php';

// Récupération des publications (Jointure pour avoir le nom de l'auteur)
$stmt = $pdo->query("SELECT p.*, u.noms_complet as auteur FROM publications p LEFT JOIN users u ON p.auteur_id = u.codeagent ORDER BY p.date_publication DESC");
$publications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gérer les Publications | Wapandaji</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-[#f8fafc] flex min-h-screen">
    <?php include '../views/components/sidebar_admin.php'; ?>


    <main class="flex-grow p-8">
        <header class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-black text-gray-800 uppercase tracking-tighter">Publications</h1>
                <p class="text-gray-500">Gérez vos articles, vidéos et documents PDF.</p>
            </div>
            <a href="ajouter_publication.php" class="bg-[#b54d03] text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-orange-900/20 hover:bg-[#62b647] transition-all">
                <i class="fas fa-plus mr-2"></i> NOUVELLE PUBLICATION
            </a>
        </header>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="p-5 text-xs font-black uppercase text-gray-400">Date</th>
                        <th class="p-5 text-xs font-black uppercase text-gray-400">Titre</th>
                        <th class="p-5 text-xs font-black uppercase text-gray-400">Type</th>
                        <th class="p-5 text-xs font-black uppercase text-gray-400">Auteur</th>
                        <th class="p-5 text-xs font-black uppercase text-gray-400 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php foreach ($publications as $pub): ?>
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="p-5 text-sm text-gray-500"><?= date('d/m/Y', strtotime($pub['date_publication'])) ?></td>
                            <td class="p-5 font-bold text-gray-800"><?= htmlspecialchars($pub['titre']) ?></td>
                            <td class="p-5">
                                <span class="px-3 py-1 bg-orange-50 text-[#b54d03] rounded-full text-[10px] font-black uppercase">
                                    <?= $pub['type_contenu'] ?>
                                </span>
                            </td>
                            <td class="p-5 text-sm text-gray-600"><?= htmlspecialchars($pub['auteur']) ?></td>
                            <td class="p-5 text-right space-x-2">
                                <a href="editer_publication.php?id=<?= $pub['id'] ?>" class="inline-block p-2 text-blue-500 hover:bg-blue-50 rounded-lg"><i class="fas fa-edit"></i></a>
                                <a href="supprimer_pub.php?id=<?= $pub['id'] ?>"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette publication ainsi que ses fichiers ?');"
                                    class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>  
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>