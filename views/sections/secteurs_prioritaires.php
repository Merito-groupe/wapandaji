<style>
    /* Section Container */
    .priority-section {
        background-color: #ffffff;
        overflow: hidden;
    }

    /* Carte de base */
    .priority-card {
        position: relative;
        background: #ffffff;
        border-radius: 2rem; /* Très arrondi */
        padding: 3rem 2rem;
        transition: all 0.5s cubic-bezier(0.25, 1, 0.5, 1);
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        border: 1px solid #77A07BFF; /* Bordure légère de base */
    }

    /* Bordures stylisées incomplètes (Effet UI Moderne) */
    .priority-card::before, .priority-card::after {
        content: '';
        position: absolute;
        width: 60px;
        height: 60px;
        transition: all 0.5s ease;
        z-index: -1;
        opacity: 0;
    }
    /* Coin Haut Gauche */
    .priority-card::before {
        top: 0; left: 0;
        border-top: 4px solid #b54d03;
        border-left: 4px solid #b54d03;
        border-top-left-radius: 2rem;
    }
    /* Coin Bas Droite */
    .priority-card::after {
        bottom: 0; right: 0;
        border-bottom: 4px solid #62b647;
        border-right: 4px solid #62b647;
        border-bottom-right-radius: 2rem;
    }

    /* Hover Effects */
    .priority-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
    }

    .priority-card:hover::before, .priority-card:hover::after {
        opacity: 1;
        width: 100px;
        height: 100px;
    }

    /* Icon Animation Container */
    .icon-wrapper {
        width: 80px;
        height: 80px;
        background: #f8fafc;
        border-radius: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 2rem;
        transition: all 0.4s ease;
    }

    .priority-card:hover .icon-wrapper {
        background: #b54d03;
        color: white;
        transform: rotateY(360deg);
    }

    /* Typography */
    .priority-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 1rem;
    }
    .priority-text {
        color: #64748b;
        font-size: 0.95rem;
        line-height: 1.6;
    }
</style>

<section class="priority-section py-20">
    <div class="container mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-4xl font-black text-gray-900 mb-4">Nos Secteurs <span class="text-[#b54d03]">Prioritaires</span></h2>
            <p class="text-gray-500  ">Concentrer nos efforts là où l'impact est le plus vital pour le développement durable.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            
            <div class="priority-card opacity-0 translate-y-10 transition-all duration-700" data-aos="fade-up">
                <div class="icon-wrapper text-[#b54d03]">
                    <i class="fas fa-venus"></i>
                </div>
                <h3 class="priority-title">Droits & Autonomisation</h3>
                <p class="priority-text">
                    Notre cœur de métier : promouvoir l'égalité des genres et renforcer le leadership féminin pour une société plus juste.
                </p>
            </div>

            <div class="priority-card opacity-0 translate-y-10 transition-all duration-700" data-aos="fade-up" data-delay="200">
                <div class="icon-wrapper text-[#62b647]">
                    <i class="fas fa-seedling"></i>
                </div>
                <h3 class="priority-title">Sécurité Alimentaire</h3>
                <p class="priority-text">
                    Soutien aux petits producteurs agricoles et projets de nutrition pour assurer l'autosuffisance des ménages ruraux.
                </p>
            </div>

            <div class="priority-card opacity-0 translate-y-10 transition-all duration-700" data-aos="fade-up" data-delay="400">
                <div class="icon-wrapper text-[#b54d03]">
                    <i class="fas fa-dove"></i>
                </div>
                <h3 class="priority-title">Paix & Cohésion Sociale</h3>
                <p class="priority-text">
                    Médiation communautaire et résolution de conflits pour restaurer un climat de confiance et de paix durable.
                </p>
            </div>

        </div>
    </div>
</section>



<script>
document.addEventListener('DOMContentLoaded', () => {
    const priorityCards = document.querySelectorAll('.priority-card');

    const cardObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                // On ajoute un délai progressif pour chaque carte
                setTimeout(() => {
                    entry.target.classList.remove('opacity-0', 'translate-y-10');
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                }, index * 200); // 200ms de décalage entre chaque carte
                
                cardObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.2 });

    priorityCards.forEach(card => cardObserver.observe(card));
});
</script>