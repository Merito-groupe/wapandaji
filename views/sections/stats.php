<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* Correction de la visibilité : On force une hauteur minimale */
    .impactSwiper {
        width: 100%;
        height: 100%; /* Prend toute la hauteur du parent flex */
        min-height: 450px; /* Sécurité pour la visibilité */
        border-radius: 24px;
    }

    .swiper-slide img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover; /* Important pour que l'image remplisse le slide sans se déformer */
    }

    /* Style Glassmorphism */
    .glass-caption {
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .swiper-pagination-bullet-active { background: #b54d03 !important; }
</style>

<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-stretch gap-8">
            
            <div class="w-full lg:w-1/2 flex flex-col">
                <div class="mb-4">
                    <h2 class="text-3xl font-black text-gray-800 leading-tight">
                        Notre Impact en <span class="text-[#b54d03]">Chiffres</span>
                    </h2>
                    <p class="text-gray-500 italic text-sm">L'engagement de Wapandaji sur le terrain.</p>
                </div>

                <div class="flex-grow relative shadow-2xl rounded-3xl overflow-hidden">
                    <div class="swiper impactSwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="public/assets/img/impact-image.png" alt="Impact 1">
                            </div>
                            <div class="swiper-slide">
                                <img src="public/assets/img/impact-image1.jpg" alt="Impact 2">
                            </div>
                            <div class="swiper-slide">
                                <img src="public/assets/img/impact-image2.jpg" alt="Impact 3">
                            </div>
                            <div class="swiper-slide">
                                <img src="public/assets/img/impact-image3.jpg" alt="Impact 4">
                            </div>
                        </div>

                        <div class="absolute bottom-6 left-6 right-6 p-6 z-20 glass-caption rounded-2xl shadow-lg">
                            <p class="  font-medium text-lg text-[#b54d03] ">
                                Wapandaji : Au cœur du développement communautaire depuis 2001.
                            </p>
                        </div>

                        <div class="swiper-button-next !text-white hover:scale-110 transition-transform"></div>
                        <div class="swiper-button-prev !text-white hover:scale-110 transition-transform"></div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col justify-center items-center p-8 bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                    <div class="w-14 h-14 rounded-full bg-[#fdf8f4] flex items-center justify-center mb-4">
                        <i class="fas fa-history text-[#b54d03] text-xl"></i>
                    </div>
                    <div class="text-4xl font-black text-gray-800 counter" data-target="24">0</div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Ans d'expérience</div>
                </div>

                <div class="flex flex-col justify-center items-center p-8 bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                    <div class="w-14 h-14 rounded-full bg-[#f4f9f2] flex items-center justify-center mb-4">
                        <i class="fas fa-briefcase text-[#62b647] text-xl"></i>
                    </div>
                    <div class="text-4xl font-black text-gray-800 counter" data-target="24">0</div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Projets réalisés</div>
                </div>

                <div class="flex flex-col justify-center items-center p-8 bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                    <div class="w-14 h-14 rounded-full bg-[#f4f9f2] flex items-center justify-center mb-4">
                        <i class="fas fa-map-marker-alt text-[#62b647] text-xl"></i>
                    </div>
                    <div class="text-4xl font-black text-gray-800 counter" data-target="6">0</div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Bureaux</div>
                </div>

                <div class="flex flex-col justify-center items-center p-8 bg-white rounded-3xl shadow-sm border border-gray-100 hover:shadow-xl transition-all">
                    <div class="w-14 h-14 rounded-full bg-[#fdf8f4] flex items-center justify-center mb-4">
                        <i class="fas fa-bullseye text-[#b54d03] text-xl"></i>
                    </div>
                    <div class="text-4xl font-black text-gray-800 counter" data-target="10">0</div>
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-2">Domaines d'action</div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Initialisation Swiper
    const swiper = new Swiper(".impactSwiper", {
        loop: true,
        effect: "fade",
        autoplay: { delay: 4000 },
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
    });

    // Animation Compteurs
    const counters = document.querySelectorAll('.counter');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                const target = +entry.target.getAttribute('data-target');
                let count = 0;
                const update = () => {
                    count += target / 60;
                    if(count < target) {
                        entry.target.innerText = Math.ceil(count);
                        requestAnimationFrame(update);
                    } else { entry.target.innerText = target; }
                };
                update();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    counters.forEach(c => observer.observe(c));
});
</script>