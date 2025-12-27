<style>
    :root {
        --primary: #62b647;
        --secondary: #b54d03;
    }

    /* Animations de texte en cascade */
    @keyframes heroFadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .reveal-text { opacity: 0; }
    .active .reveal-text { animation: heroFadeUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }
    
    .delay-1 { animation-delay: 0.2s !important; }
    .delay-2 { animation-delay: 0.4s !important; }
    .delay-3 { animation-delay: 0.6s !important; }

    /* Boutons Hero avec effet de survol "Glint" */
    .btn-hero {
        position: relative;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        text-transform: uppercase;
        letter-spacing: 1.5px;
        z-index: 1;
    }

    .btn-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: all 0.6s;
        z-index: -1;
    }

    .btn-hero:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
        filter: brightness(1.1);
    }

    .btn-hero:hover::before { left: 100%; }

    .btn-outline-custom:hover {
        background-color: white;
        color: black !important;
    }

    /* Flèches de navigation Suivant/Précédent */
    .nav-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: white;
        width: 54px;
        height: 54px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 40;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .nav-arrow:hover {
        background: var(--primary);
        border-color: transparent;
        box-shadow: 0 0 20px rgba(98, 182, 71, 0.4);
    }

    .nav-prev { left: 25px; }
    .nav-next { right: 25px; }

    @media (max-width: 768px) {
        .nav-arrow { display: none; } /* Masqué sur mobile pour laisser place au texte */
    }
</style>

<header class="relative h-[85vh] flex items-center justify-center text-white overflow-hidden bg-black">
    
    <div class="slide-item active absolute inset-0 w-full h-full opacity-100 transition-opacity duration-2000 z-10">
        <img src="public/assets/img/hero1.jpg" class="absolute inset-0 w-full h-full object-cover brightness-[0.2]" alt="Wapandaji Engagement">
        <div class="relative z-20 h-full flex flex-col items-center justify-center text-center px-4 max-w-5xl mx-auto">
            <h2 class="reveal-text delay-1 text-3xl md:text-6xl font-bold mb-6 italic leading-tight">
                "Wapandaji : Plus de <span class="text-primary">20 ans d'engagement</span> au cœur du Tanganyika."
            </h2>
            <p class="reveal-text delay-2 text-lg md:text-xl mb-10 font-light max-w-3xl leading-relaxed opacity-90">
                Depuis 2001, nous semons les graines du développement et de la dignité humaine. Membre actif de la société civile, nous transformons la vulnérabilité en autonomie.
            </p>
            <div class="reveal-text delay-3 flex gap-4">
                <a href="contact" class="btn-hero bg-primary px-10 py-4 rounded-full font-bold shadow-lg">Nous soutenir</a>
            </div>
        </div>
    </div>

    <div class="slide-item absolute inset-0 w-full h-full opacity-0 transition-opacity duration-2000 z-0">
        <img src="public/assets/img/hero2.jpg" class="absolute inset-0 w-full h-full object-cover brightness-[0.2]" alt="Autonomisation">
        <div class="relative z-20 h-full flex flex-col items-center justify-center text-center px-4 max-w-5xl mx-auto">
            <h2 class="reveal-text delay-1 text-3xl md:text-6xl font-bold mb-6 italic leading-tight">
                "Bâtir l'avenir par l'<span class="text-secondary">autonomisation</span> des femmes."
            </h2>
            <p class="reveal-text delay-2 text-lg md:text-xl mb-10 font-light max-w-3xl leading-relaxed">
                Nous agissons pour que chaque femme devienne actrice de son propre changement et de celui de sa communauté.
            </p>
            <div class="reveal-text delay-3 flex gap-4">
                <a href="actions" class="btn-hero bg-secondary px-10 py-4 rounded-full font-bold shadow-lg">Voir nos actions</a>
            </div>
        </div>
    </div>

    <div class="slide-item absolute inset-0 w-full h-full opacity-0 transition-opacity duration-2000 z-0">
        <img src="public/assets/img/hero3.jpg" class="absolute inset-0 w-full h-full object-cover brightness-[0.2]" alt="Paix">
        <div class="relative z-20 h-full flex flex-col items-center justify-center text-center px-4 max-w-5xl mx-auto">
            <h2 class="reveal-text delay-1 text-3xl md:text-6xl font-bold mb-6 italic leading-tight">
                "Actions concrètes pour une <span class="text-primary">paix durable</span>."
            </h2>
            <p class="reveal-text delay-2 text-lg md:text-xl mb-10 font-light max-w-3xl leading-relaxed">
                Intervention sur le front de la santé, de l'éducation et de la résolution des conflits dans les 6 territoires.
            </p>
            <div class="reveal-text delay-3 flex gap-4">
                <a href="contact" class="btn-hero btn-outline-custom border-2 border-white px-10 py-4 rounded-full font-bold shadow-lg">Nous contacter</a>
            </div>
        </div>
    </div>

    <button id="prevBtn" class="nav-arrow nav-prev">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
    </button>
    <button id="nextBtn" class="nav-arrow nav-next">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
    </button>

    <div class="absolute bottom-8 flex space-x-3 z-30">
        <button class="dot w-10 h-1.5 rounded-full bg-primary transition-all duration-500"></button>
        <button class="dot w-10 h-1.5 rounded-full bg-white bg-opacity-30 transition-all duration-500"></button>
        <button class="dot w-10 h-1.5 rounded-full bg-white bg-opacity-30 transition-all duration-500"></button>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.slide-item');
    const dots = document.querySelectorAll('.dot');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    let currentIndex = 0;
    let slideInterval;

    function showSlide(index) {
        // Bouclage des index
        if (index >= slides.length) index = 0;
        if (index < 0) index = slides.length - 1;
        currentIndex = index;

        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            slide.classList.replace('opacity-100', 'opacity-0');
            slide.style.zIndex = "0";
            
            if(dots[i]) {
                dots[i].classList.replace('bg-primary', 'bg-white');
                dots[i].classList.add('bg-opacity-30');
                dots[i].style.width = "24px";
            }
        });
        
        slides[currentIndex].classList.replace('opacity-0', 'opacity-100');
        slides[currentIndex].classList.add('active');
        slides[currentIndex].style.zIndex = "10";
        
        if(dots[currentIndex]) {
            dots[currentIndex].classList.replace('bg-white', 'bg-primary');
            dots[currentIndex].classList.remove('bg-opacity-30');
            dots[currentIndex].style.width = "40px";
        }
    }

    function startAutoSlide() {
        stopAutoSlide();
        slideInterval = setInterval(() => {
            showSlide(currentIndex + 1);
        }, 8500);
    }

    function stopAutoSlide() {
        clearInterval(slideInterval);
    }

    // Navigation boutons
    nextBtn.addEventListener('click', () => {
        showSlide(currentIndex + 1);
        startAutoSlide(); // Réinitialise le timer
    });

    prevBtn.addEventListener('click', () => {
        showSlide(currentIndex - 1);
        startAutoSlide(); // Réinitialise le timer
    });

    // Navigation dots
    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            showSlide(i);
            startAutoSlide();
        });
    });

    // Lancement initial
    startAutoSlide();
});
</script>