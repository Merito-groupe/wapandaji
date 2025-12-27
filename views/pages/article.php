<?php
require_once 'app/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

try {
    // 1. Récupérer l'article actuel
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch();

    if (!$article) {
        header("Location: index.php");
        exit();
    }

    // 2. Récupérer 5 autres articles (différents de l'actuel)
    $stmt_others = $pdo->prepare("SELECT id, titre, image_couverture, date_publication FROM publications WHERE id != ? ORDER BY date_publication DESC LIMIT 5");
    $stmt_others->execute([$id]);
    $suggestions = $stmt_others->fetchAll();

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['titre']) ?> | Wapandaji</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; }
        
        .article-content img { border-radius: 1.5rem; margin: 2rem 0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .article-content p { margin-bottom: 1.5rem; line-height: 1.8; color: #374151; font-size: 1.1rem; }
        .article-content h2 { font-size: 1.8rem; font-weight: 800; margin-top: 2rem; margin-bottom: 1rem; color: #111827; }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <main class="container mx-auto px-4 py-12 lg:py-20">
        
        <nav class="flex mb-8 animate-fade-in" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="index.php" class="text-sm font-medium text-gray-500 hover:text-[#62b647] transition-colors">
                        <i class="fas fa-home mr-2"></i> Accueil
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-300 text-xs mx-2"></i>
                        <span class="text-sm font-medium text-gray-400 truncate max-w-[200px]">
                            <?= htmlspecialchars($article['titre']) ?>
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="flex flex-col lg:flex-row gap-16">
            
            <article class="lg:w-2/3 animate-fade-in" style="animation-delay: 0.2s">
                
                <div class="flex items-center gap-4 mb-6">
                    <span class="px-4 py-1.5 bg-[#62b647]/10 text-[#62b647] rounded-full text-xs font-black uppercase tracking-widest">
                        <?= $article['type_contenu'] ?>
                    </span>
                    <span class="text-gray-400 text-sm font-medium">
                        <i class="far fa-calendar-alt mr-2"></i> <?= date('d M Y', strtotime($article['date_publication'])) ?>
                    </span>
                </div>

                <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-8 leading-[1.1] tracking-tight">
                    <?= htmlspecialchars($article['titre']) ?>
                </h1>

                <?php if(!empty($article['image_couverture'])): ?>
                <div class="rounded-[2.5rem] overflow-hidden shadow-2xl mb-12">
                    <img src="<?= $article['image_couverture'] ?>" class="w-full h-auto object-cover max-h-[500px]" alt="<?= htmlspecialchars($article['titre']) ?>">
                </div>
                <?php endif; ?>

                <div class="article-content prose prose-lg max-w-none">
                    <?= $article['contenu'] ?>
                </div>

                <?php if(!empty($article['video_url'])): ?>
                <div class="mt-12 p-8 bg-black rounded-[2.5rem] overflow-hidden relative group">
                    <h3 class="text-white font-bold mb-4 flex items-center gap-2 text-sm uppercase tracking-widest">
                        <i class="fab fa-youtube text-red-500"></i> Reportage Vidéo
                    </h3>
                    <div class="aspect-video">
                        <?php 
                            // Conversion rapide URL youtube en embed
                            $video_id = explode("?v=", $article['video_url'])[1] ?? '';
                        ?>
                        <iframe class="w-full h-full rounded-xl" src="https://www.youtube.com/embed/<?= $video_id ?>" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>
                <?php endif; ?>

                <div class="mt-16 pt-8 border-t border-gray-100 flex justify-between items-center">
                    <a href="index.php" class="text-gray-400 hover:text-black font-black uppercase text-xs tracking-[0.2em] transition-all">
                        <i class="fas fa-long-arrow-alt-left mr-2"></i> Retour aux réalisations
                    </a>
                </div>
            </article>

            <aside class="lg:w-1/3 space-y-12">
                <div class="sticky top-12">
                    <h3 class="text-xl font-black text-gray-900 mb-8 uppercase tracking-tighter">
                        Ça pourra vous <span class="text-[#b54d03]">intéresser</span> !
                    </h3>

                    <div class="space-y-8">
                        <?php foreach($suggestions as $suggest): ?>
                        <a href="article.php?id=<?= $suggest['id'] ?>" class="group flex gap-4 items-start border-b border-gray-50 pb-6 transition-all hover:translate-x-2">
                            <div class="w-24 h-24 shrink-0 rounded-2xl overflow-hidden shadow-sm">
                                <img src="<?= !empty($suggest['image_couverture']) ? $suggest['image_couverture'] : 'public/assets/img/default.png' ?>" 
                                     class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500" alt="">
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-[#62b647] uppercase tracking-widest mb-1">
                                    <?= date('d M Y', strtotime($suggest['date_publication'])) ?>
                                </span>
                                <h4 class="font-bold text-gray-800 leading-snug group-hover:text-[#b54d03] transition-colors line-clamp-2 uppercase text-sm">
                                    <?= htmlspecialchars($suggest['titre']) ?>
                                </h4>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-12 p-8 bg-[#62b647] rounded-[2rem] text-white shadow-xl shadow-green-200/50">
                        <h4 class="text-xl font-black mb-4 leading-tight">Suivez nos impacts au quotidien.</h4>
                        <p class="text-white/80 text-sm mb-6">Wapandaji travaille pour la résilience sociale et le leadership.</p>
                        <div class="w-12 h-1 bg-white/30 rounded-full"></div>
                    </div>
                </div>
            </aside>

        </div>
    </main>

    </body>
</html>