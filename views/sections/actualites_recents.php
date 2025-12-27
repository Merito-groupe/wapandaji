<?php
require_once 'app/db.php'; // Ajuste le chemin selon ta structure

try {
    // Récupération des 2 dernières publications
    $stmt = $pdo->query("SELECT * FROM publications ORDER BY date_publication DESC LIMIT 2");
    $articles = $stmt->fetchAll();
} catch (Exception $e) {
    $articles = [];
}
?>

<style>
    /* Ta section Setup existante */
    .news-section { background-color: #B8E7B4FF; overflow: hidden; }

    /* Card Style */
    .news-card {
        display: flex;
        flex-direction: column;
        background: white;
        border-radius: 2rem;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.4s ease;
    }

    @media (min-width: 1024px) {
        .news-card { flex-direction: row; align-items: stretch; height: 380px; }
        .news-card.reverse { flex-direction: row-reverse; }
        .news-content { width: 50%; padding: 3rem; }
        .news-image { width: 50%; }
    }

    .news-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .news-card:hover .news-image img { transform: scale(1.05); }

    .badge-year {
        background: #63B64722; /* Légère couleur de fond pour lisibilité */
        color: #63B647;
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: bold;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .btn-read-more {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #b54d03;
        font-weight: bold;
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
        margin-top: 1.5rem;
    }

    .btn-read-more:hover { gap: 12px; border-color: #b54d03; }

    /* Animation Classes */
    .reveal-left { opacity: 0; transform: translateX(-50px); transition: all 0.8s ease; }
    .reveal-right { opacity: 0; transform: translateX(50px); transition: all 0.8s ease; }
    .active { opacity: 1; transform: translateX(0); }
</style>

<section class="news-section py-12">
    <div class="container mx-auto px-6">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black text-gray-900">Dernières <span class="text-[#b54d03]">Réalisations</span></h2>
            <div class="w-16 h-1 bg-[#62b647] mx-auto mt-2"></div>
        </div>

        <div class="flex flex-col gap-10 max-w-6xl mx-auto">
            
            <?php if (!empty($articles)): ?>
                <?php foreach ($articles as $index => $article): 
                    // Alternance des classes pour le design
                    $isEven = ($index % 2 == 0);
                    $revealClass = $isEven ? 'reveal-left' : 'reveal-right';
                    $reverseClass = $isEven ? '' : 'reverse';
                    
                    // Nettoyage du contenu (enlever les balises HTML de Quill pour l'aperçu)
                    $excerpt = strip_tags($article['contenu']);
                    if (strlen($excerpt) > 180) $excerpt = substr($excerpt, 0, 180) . '...';

                    // Image par défaut si vide
                    $imagePath = !empty($article['image_couverture']) ? $article['image_couverture'] : 'public/assets/img/default-news.png';
                ?>
                    <div class="news-card <?= $reverseClass ?> <?= $revealClass ?>">
                        <div class="news-content flex flex-col justify-center p-8">
                            <span class="badge-year">
                                <?= $isEven ? 'PROJET ACTUEL' : 'NOUVEAUTÉ' ?> <?= date('Y', strtotime($article['date_publication'])) ?>
                            </span>
                            
                            <h3 class="text-2xl font-black text-gray-800 mb-3 uppercase leading-tight">
                                <?= htmlspecialchars($article['titre']) ?>
                            </h3>
                            
                            <p class="text-gray-600 leading-relaxed text-sm">
                                <?= $excerpt ?>
                            </p>
                            
                            <?php if(!empty($article['video_url'])): ?>
                                <div class="text-xs text-[#b54d03] mt-2 font-bold italic">
                                    <i class="fab fa-youtube mr-1"></i> Contenu Vidéo disponible
                                </div>
                            <?php endif; ?>

                            <a href="article.php?id=<?= $article['id'] ?>" class="btn-read-more">
                                Découvrir la suite <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="news-image">
                            <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($article['titre']) ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-gray-500 italic">Aucune réalisation publiée pour le moment.</p>
            <?php endif; ?>

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const observerOptions = { threshold: 0.2 };

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                revealObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal-left, .reveal-right').forEach(el => {
        revealObserver.observe(el);
    });
});
</script>













<!-- <style>
    /* Section Setup */
    .news-section {
        background-color: #B8E7B4FF;
        overflow: hidden;
    }

    /* Card Style */
    .news-card {
        display: flex;
        flex-direction: column;
        background: white;
        border-radius: 2rem;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.4s ease;
    }

    @media (min-width: 1024px) {
        .news-card { flex-direction: row; align-items: stretch; height: 380px; }
        .news-card.reverse { flex-direction: row-reverse; }
        .news-content { width: 50%; padding: 3rem; }
        .news-image { width: 50%; }
    }

    .news-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .news-card:hover .news-image img {
        transform: scale(1.05);
    }

    /* Badge 2025 */
    .badge-year {
        background: #63B64700;
        color: green;
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: bold;
        display: inline-block;
        margin-bottom: 1rem;
    }

    /* Button Style */
    .btn-read-more {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #b54d03;
        font-weight: bold;
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
        margin-top: 1.5rem;
    }

    .btn-read-more:hover {
        gap: 12px;
        border-color: #b54d03;
    }

    /* Animation Classes */
    .reveal-left { opacity: 0; transform: translateX(-50px); transition: all 0.8s ease; }
    .reveal-right { opacity: 0; transform: translateX(50px); transition: all 0.8s ease; }
    .active { opacity: 1; transform: translateX(0); }
</style>

<section class="news-section py-12">
    <div class="container mx-auto px-6">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-black text-gray-900">Dernières <span class="text-[#b54d03]">Réalisations</span></h2>
            <div class="w-16 h-1 bg-[#62b647] mx-auto mt-2"></div>
        </div>

        <div class="flex flex-col gap-10 max-w-6xl mx-auto">
            
            <div class="news-card reveal-left">
                <div class="news-content flex flex-col justify-center p-8">
                    <span class="badge-year">2025 - 2026</span>
                    <h3 class="text-2xl font-black text-gray-800 mb-3 uppercase leading-tight">Mwanamke Shujaa</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">
                        Financé par l'<b>Union Européenne</b>, ce projet renforce le leadership féminin et la participation politique des femmes à Kalemie (Tanganyika). Une initiative majeure pour la prise de décision inclusive.
                    </p>
                    <div class="text-xs text-gray-400 mt-2 italic">Bailleur : Louvain Coopération / UE</div>
                    <a href="#" class="btn-read-more">
                        Découvrir le projet <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="news-image">
                    <img src="public/assets/img/projet-femme.png" alt="Leadership féminin Kalemie">
                </div>
            </div>

            <div class="news-card reverse reveal-right">
                <div class="news-content flex flex-col justify-center p-8">
                    <span class="badge-year">Nouveau 2025</span>
                    <h3 class="text-2xl font-black text-gray-800 mb-3 uppercase leading-tight">Atelier Coupe-Couture</h3>
                    <p class="text-gray-600 leading-relaxed text-sm">
                        Appui à l'autonomisation de 10 veuves et 5 filles-mères à travers la formation technique et l'équipement. Un projet de résilience sociale essentiel pour l'économie locale.
                    </p>
                    <div class="text-xs text-gray-400 mt-2 italic">Bailleur : PNUD / COMREC</div>
                    <a href="#" class="btn-read-more">
                        Lire plus <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="news-image">
                    <img src="public/assets/img/projet-couture.png" alt="Atelier de couture veuves">
                </div>
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const observerOptions = {
        threshold: 0.2
    };

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                revealObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal-left, .reveal-right').forEach(el => {
        revealObserver.observe(el);
    });
});
</script> -->