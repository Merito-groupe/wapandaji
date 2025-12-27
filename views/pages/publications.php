<?php
require_once 'app/db.php';

// 1. CONFIGURATION DE LA PAGINATION
$limit = 6; // Nombre d'articles par page
$page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

try {
    // 2. COMPTER LE TOTAL POUR LA PAGINATION
    $totalArticles = $pdo->query("SELECT COUNT(*) FROM publications")->fetchColumn();
    $totalPages = ceil($totalArticles / $limit);

    // 3. RÉCUPÉRER LES ARTICLES DE LA PAGE ACTUELLE
    $stmt = $pdo->prepare("SELECT * FROM publications ORDER BY date_publication DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $articles = $stmt->fetchAll();
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<style>
    /* Animation d'entrée */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-reveal { animation: fadeInUp 0.6s ease-out forwards; }

    /* Effet Carte 3D */
    .card-3d-container { perspective: 1000px; }
    .card-3d {
        transition: transform 0.5s cubic-bezier(0.23, 1, 0.32, 1), box-shadow 0.5s;
        transform-style: preserve-3d;
    }
    .card-3d:hover {
        transform: rotateX(2deg) rotateY(-2deg) translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
    }

    /* Style Pagination */
    .page-link-active {
        background: #62b647;
        color: white;
        box-shadow: 0 10px 20px -5px rgba(98, 182, 71, 0.4);
    }
</style>

<div class="bg-white min-h-screen">
    <div class="bg-gray-50 py-12 border-b border-gray-100">
        <div class="container mx-auto px-6">
            <nav class="flex mb-4 text-sm font-bold uppercase tracking-widest" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li><a href="index.php?url=home" class="text-gray-400 hover:text-[#62b647] transition-colors">Accueil</a></li>
                    <li class="text-gray-300">/</li>
                    <li class="text-[#b54d03]">Publications</li>
                </ol>
            </nav>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 uppercase tracking-tighter">
                Toutes nos <span class="text-[#62b647]">Actualités</span>
            </h1>
        </div>
    </div>

    <section class="py-20 container mx-auto px-6">
        <?php if (!empty($articles)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <?php foreach ($articles as $index => $article): 
                    $delay = ($index % 3) * 0.1; 
                    $imagePath = !empty($article['image_couverture']) ? $article['image_couverture'] : 'public/assets/img/default.png';
                ?>
                <div class="card-3d-container animate-reveal" style="animation-delay: <?= $delay ?>s">
                    <a href="index.php?url=article&id=<?= $article['id'] ?>" class="block h-full">
                        <article class="card-3d bg-white rounded-[2.5rem] overflow-hidden border border-gray-50 h-full flex flex-col">
                            <div class="relative aspect-[4/3] overflow-hidden">
                                <img src="<?= $imagePath ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="">
                                <div class="absolute top-5 left-5">
                                    <span class="px-4 py-1.5 bg-white/90 backdrop-blur-md text-black text-[10px] font-black uppercase tracking-widest rounded-full shadow-sm">
                                        <?= htmlspecialchars($article['type_contenu']) ?>
                                    </span>
                                </div>
                            </div>

                            <div class="p-8 flex-grow flex flex-col">
                                <span class="text-[#62b647] text-[10px] font-black uppercase tracking-[0.2em] mb-3">
                                    <?= date('d M Y', strtotime($article['date_publication'])) ?>
                                </span>
                                <h3 class="text-xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-[#b54d03] transition-colors">
                                    <?= htmlspecialchars($article['titre']) ?>
                                </h3>
                                <p class="text-gray-500 text-sm line-clamp-3 mb-6 leading-relaxed">
                                    <?= strip_tags($article['contenu']) ?>
                                </p>
                                <div class="mt-auto pt-6 border-t border-gray-50 flex items-center justify-between">
                                    <span class="text-[#b54d03] font-black text-[10px] uppercase tracking-widest">Lire l'article</span>
                                    <i class="fas fa-arrow-right text-[#b54d03] text-xs"></i>
                                </div>
                            </div>
                        </article>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
            <div class="mt-20 flex justify-center items-center space-x-3">
                <?php if($page > 1): ?>
                <a href="index.php?url=publications&p=<?= $page - 1 ?>" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-gray-100 text-gray-400 hover:border-[#62b647] hover:text-[#62b647] transition-all">
                    <i class="fas fa-chevron-left text-xs"></i>
                </a>
                <?php endif; ?>

                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                <a href="index.php?url=publications&p=<?= $i ?>" 
                   class="w-12 h-12 flex items-center justify-center rounded-2xl font-black text-sm transition-all <?= ($i == $page) ? 'page-link-active' : 'bg-white border border-gray-100 text-gray-400 hover:bg-gray-50' ?>">
                    <?= $i ?>
                </a>
                <?php endfor; ?>

                <?php if($page < $totalPages): ?>
                <a href="index.php?url=publications&p=<?= $page + 1 ?>" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-gray-100 text-gray-400 hover:border-[#62b647] hover:text-[#62b647] transition-all">
                    <i class="fas fa-chevron-right text-xs"></i>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="py-20 text-center">
                <i class="fas fa-newspaper text-gray-100 text-8xl mb-6"></i>
                <p class="text-gray-400 font-bold uppercase tracking-widest">Aucun article trouvé</p>
            </div>
        <?php endif; ?>
    </section>
</div>