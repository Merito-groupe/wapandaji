<?php
require_once 'app/db.php';

$limit = 9;
$page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
$offset = ($page - 1) * $limit;

try {
    $total = $pdo->query("SELECT COUNT(*) FROM projets")->fetchColumn();
    $totalPages = ceil($total / $limit);

    $stmt = $pdo->prepare("SELECT * FROM projets ORDER BY id DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $projets = $stmt->fetchAll();
} catch (Exception $e) {
    $projets = [];
}
?>

<style>
    .actions-hero {
        position: relative;
        background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.65)),
            url('public/assets/img/bgactions.png') no-repeat center center fixed;
        background-size: cover;
        overflow: hidden;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    .accordion-content {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        max-height: 0;
        overflow: hidden;
        opacity: 0;
    }

    .accordion-content.open {
        max-height: 600px;
        opacity: 1;
        margin-top: 1.5rem;
        padding-bottom: 0.5rem;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.4s ease-out forwards;
    }
</style>

<section class="actions-hero py-12 min-h-screen">
    <div class="container mx-auto px-6">

        <div class="text-center mb-10">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-3 uppercase tracking-tighter italic">
                Nos <span class="text-[#62b647]">Impacts</span>
            </h1>
            <div class="w-16 h-1.5 bg-[#b54d03] mx-auto mb-4 rounded-full"></div>
            <p class="text-lg text-gray-200 max-w-2xl mx-auto font-light leading-snug">
                Depuis 2002, chaque projet est une pierre posée pour l'avenir des femmes et des enfants à Kalemie.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (!empty($projets)): ?>
                <?php foreach ($projets as $row): ?>
                    <div class="glass-card group rounded-[2.5rem] shadow-xl transition-all duration-500 hover:-translate-y-1 border border-gray-100">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-[#62b647] rounded-2xl flex items-center justify-center text-white shadow-lg shadow-green-900/20 transition-transform group-hover:rotate-12">
                                    <i class="fas fa-hand-holding-heart text-lg"></i>
                                </div>
                                <span class="px-4 py-1 bg-gray-100 rounded-full text-[10px] font-black text-gray-500 uppercase tracking-widest border border-gray-200">
                                    <?= $row['periode'] ?>
                                </span>
                            </div>

                            <h3 class="text-md font-black text-gray-600   mb-29 pb-233 min-h-[3rem]   uppercase">
                                <?= htmlspecialchars($row['titre']) ?>
                            </h3> 
                            

                            <div class="mt-2 border-t border-gray-100 pt-4">
                                <button onclick="toggleAccordion(<?= $row['id'] ?>)"
                                    class="w-full flex items-center justify-between group/btn focus:outline-none">
                                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-[#b54d03]">Afficher les détails</span>
                                    <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center group-hover/btn:bg-[#b54d03] group-hover/btn:text-white transition-all shadow-sm">
                                        <i id="icon-<?= $row['id'] ?>" class="fas fa-chevron-down text-[10px] transition-transform duration-300"></i>
                                    </div>
                                </button>

                                <div id="content-<?= $row['id'] ?>" class="accordion-content space-y-6">

                                    <div class="w-full p-5 bg-orange-50/80 rounded-2xl border border-orange-100 shadow-inner mb-5">
                                        <p class="text-[9px] uppercase font-black text-[#b54d03] mb-3 tracking-widest flex items-center gap-2">
                                            <span class="w-4 h-px bg-[#b54d03]"></span> Désignation complète
                                        </p>
                                        <p class="text-sm font-bold text-gray-800 leading-relaxed italic">
                                            "<?= htmlspecialchars($row['titre']) ?>"
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 px-1">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 shrink-0 bg-white rounded-xl flex items-center justify-center text-[#62b647] shadow-sm border border-gray-100">
                                                <i class="fas fa-university text-xs"></i>
                                            </div>
                                            <div>
                                                <p class="text-[8px] uppercase font-black text-gray-400 leading-none mb-1.5">Partenaire / Bailleur</p>
                                                <p class="text-xs font-black text-gray-800"><?= htmlspecialchars($row['bailleur']) ?></p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 shrink-0 bg-white rounded-xl flex items-center justify-center text-[#62b647] shadow-sm border border-gray-100">
                                                <i class="fas fa-layer-group text-xs"></i>
                                            </div>
                                            <div>
                                                <p class="text-[8px] uppercase font-black text-gray-400 leading-none mb-1.5">Domaine d'intervention</p>
                                                <p class="text-xs font-black text-gray-800"><?= htmlspecialchars($row['categorie']) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <div class="mt-12 flex justify-center items-center gap-3">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="index.php?url=actions&p=<?= $i ?>"
                        class="px-5 py-2.5 rounded-xl font-black text-[11px] uppercase tracking-widest transition-all <?= ($i == $page) ? 'bg-[#62b647] text-white shadow-lg scale-110' : 'bg-white/10 backdrop-blur-md text-white border border-white/20 hover:bg-[#62b647]/50' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<script>
    function toggleAccordion(id) {
        const content = document.getElementById('content-' + id);
        const icon = document.getElementById('icon-' + id);

        content.classList.toggle('open');

        if (content.classList.contains('open')) {
            icon.style.transform = "rotate(180deg)";
        } else {
            icon.style.transform = "rotate(0deg)";
        }
    }
</script>