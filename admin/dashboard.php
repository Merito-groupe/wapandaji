<?php
session_start();
if (!isset($_SESSION['admin_logged'])) { header("Location: /connexion"); exit(); }
require_once '../app/db.php';

// Récupération dynamique du nombre d'articles
$total_articles = 0;
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM publications");
    $total_articles = $stmt->fetchColumn();
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wapandaji | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-card { animation: slideUp 0.5s ease-out forwards; }
    </style>
</head>
<body class="bg-[#f8fafc] flex min-h-screen">

    <?php include '../views/components/sidebar_admin.php'; ?>

    <main class="flex-grow p-8">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-black text-gray-800 uppercase tracking-tighter">Tableau de bord</h1>
                <p class="text-gray-500 text-sm">Vue d'ensemble de vos activités.</p>
            </div>
            <div class="text-xs font-black text-gray-400 uppercase tracking-widest bg-white px-4 py-2 rounded-full border border-gray-100 shadow-sm">
                <?= date('d M Y') ?>
            </div>
        </header>

        <div class="sticky top-8 z-30 grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            
            <div class="animate-card bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/40 flex items-center gap-5" style="animation-delay: 0.1s">
                <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600">
                    <i class="fas fa-newspaper text-xl"></i>
                </div>
                <div>
                    <span class="block text-3xl font-black text-gray-800 tracking-tighter"><?= $total_articles ?></span>
                    <span class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Articles publiés</span>
                </div>
            </div>

            <div class="animate-card bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/40 flex items-center gap-5" style="animation-delay: 0.2s">
                <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-[#62b647]">
                    <i class="fas fa-tasks text-xl"></i>
                </div>
                <div>
                    <span class="block text-3xl font-black text-gray-800 tracking-tighter">24</span>
                    <span class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Projets réalisés</span>
                </div>
            </div>

            <div class="animate-card bg-white p-6 rounded-[2.5rem] border border-gray-100 shadow-xl shadow-gray-200/40 flex items-center gap-5" style="animation-delay: 0.3s">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600">
                    <i class="fas fa-layer-group text-xl"></i>
                </div>
                <div>
                    <span class="block text-3xl font-black text-gray-800 tracking-tighter">10</span>
                    <span class="text-[10px] font-bold uppercase text-gray-400 tracking-widest">Domaines d'action</span>
                </div>
            </div>
        </div>

        <div class="relative z-10 bg-white rounded-[3rem] shadow-sm border border-gray-100 p-10 min-h-[1200px] mt-20">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h2 class="text-xl font-black text-gray-800 uppercase tracking-tighter">Gestion du contenu</h2>
                    <div class="h-1.5 w-10 bg-[#62b647] rounded-full mt-1"></div>
                </div>
                <button class="bg-gray-50 hover:bg-gray-100 text-gray-400 px-4 py-2 rounded-xl text-xs font-black transition-all">
                    VOIR TOUT <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>

            <div class="space-y-4">
                <?php for($i=1; $i<=15; $i++): // Augmenté pour bien voir le scroll ?>
                <div class="p-4 border border-gray-50 rounded-2xl hover:bg-gray-50 transition-colors flex items-center justify-between group">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gray-100 rounded-xl"></div>
                        <div>
                            <div class="h-4 w-48 bg-gray-100 rounded mb-2 group-hover:bg-gray-200"></div>
                            <div class="h-3 w-32 bg-gray-50 rounded"></div>
                        </div>
                    </div>
                    <div class="h-8 w-8 bg-gray-50 rounded-full"></div>
                </div>
                <?php endfor; ?>
            </div>
            
         </div>
    </main>

</body>
</html>