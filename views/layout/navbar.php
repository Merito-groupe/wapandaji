<link href="https://fonts.cdnfonts.com/css/cooper-bt" rel="stylesheet">

<style>
    :root {
        --primary-color: #b54d03;
        --secondary-color: #62b647;
        --font-main: 'Cooper BT', 'Cooper Black', serif;
    }

    body { font-family: var(--font-main); }
    .font-cooper { font-family: var(--font-main); }

    /* --- DROPDOWN DESKTOP --- */
    @media (min-width: 1024px) {
        .dropdown-menu {
            display: block;
            visibility: hidden;
            opacity: 0;
            transform: translateY(15px) scale(0.95);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            pointer-events: none;
        }

        /* La zone invisible pour éviter que le menu ferme trop vite */
        .dropdown-container::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            height: 20px;
        }

        .dropdown-container:hover .dropdown-menu {
            visibility: visible;
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
    }

    /* --- ANIMATIONS ITEMS --- */
    .nav-link {
        position: relative;
        transition: color 0.3s ease;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary-color);
        transition: width 0.3s ease;
    }
    .nav-link:hover::after { width: 100%; }

    /* --- MENU MOBILE --- */
    #mobile-menu {
        display: none;
        transform: translateY(-10px);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    #mobile-menu.active {
        display: block;
        opacity: 1;
        transform: translateY(0);
    }

    /* Effet glassmorphism léger sur le menu mobile */
    .glass-mobile {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(10px);
    }
</style>

<nav class="bg-white p-4 lg:p-6 shadow-xl sticky top-0 z-[100] font-cooper">
    <div class="container mx-auto flex justify-between items-center">
        <a href="home" class="flex items-center transition-transform duration-500 hover:scale-110">
            <img src="public/assets/img/logo.png" alt="Logo Wapandaji" class="h-12 lg:h-16 w-auto object-contain">
        </a>

        <div class="hidden lg:flex space-x-8 items-center text-gray-800">
            <a href="home" class="nav-link font-bold">Accueil</a>
            <a href="about" class="nav-link font-bold">À Propos</a>
            
            <div class="relative dropdown-container group py-2">
                <button class="flex items-center hover:text-[--primary-color] transition-colors duration-300 focus:outline-none font-bold">
                    Réalisations
                    <svg class="w-4 h-4 ml-1.5 transition-transform duration-300 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                
                <div class="absolute left-0 mt-4 w-72 bg-white border border-gray-100 shadow-[0_20px_50px_rgba(0,0,0,0.15)] rounded-2xl dropdown-menu overflow-hidden">
                    <div class="p-2 space-y-1">
                        <a href="actions" class="group flex items-center p-3 rounded-xl hover:bg-orange-50 transition-all duration-300">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center mr-3 text-[--primary-color] group-hover:bg-[--primary-color] group-hover:text-white transition-colors">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                            <div>
                                <span class="block text-sm font-black">Lutte contre les violences</span>
                                <span class="block text-[10px] text-gray-500">Protection & Soutien</span>
                            </div>
                        </a>
                        <a href="actions" class="group flex items-center p-3 rounded-xl hover:bg-green-50 transition-all duration-300">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3 text-[--secondary-color] group-hover:bg-[--secondary-color] group-hover:text-white transition-colors">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div>
                                <span class="block text-sm font-black">Entrepreneuriat Féminin</span>
                                <span class="block text-[10px] text-gray-500">Autonomie financière</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <a href="publications" class="nav-link font-bold">Publications</a>
            <a href="contact" class="nav-link font-bold">Contact</a>
            
            <a href="contact" class="relative overflow-hidden bg-[--primary-color] text-white px-8 py-3 rounded-full group transition-all duration-300 hover:shadow-2xl hover:shadow-orange-200">
                <span class="relative z-10 font-black tracking-wide">FAIRE UN DON</span>
                <div class="absolute inset-0 bg-[--secondary-color] translate-y-full transition-transform duration-300 group-hover:translate-y-0"></div>
            </a>
        </div>

        <div class="lg:hidden">
            <button id="mobile-menu-button" class="p-3 text-gray-800 focus:outline-none hover:bg-gray-100 rounded-2xl transition-colors">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
                    <path id="close-icon" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="lg:hidden glass-mobile border-t border-gray-100 absolute left-0 right-0 top-full shadow-2xl rounded-b-3xl">
        <div class="flex flex-col p-8 space-y-6">
            <a href="home" class="text-xl font-black text-gray-800 flex items-center">
                <span class="w-2 h-2 bg-[--primary-color] rounded-full mr-3"></span>Accueil
            </a>
            <a href="about" class="text-xl font-black text-gray-800 flex items-center">
                <span class="w-2 h-2 bg-[--primary-color] rounded-full mr-3"></span>À Propos
            </a>
            
            <div class="space-y-4">
                <p class="text-[10px] uppercase tracking-[0.2em] text-gray-400 font-black mb-2">Nos Réalisations</p>
                <a href="actions" class="block pl-5 py-2 text-gray-600 border-l-2 border-gray-100 hover:border-[--primary-color] font-bold">Violences Basées sur le Genre</a>
                <a href="actions" class="block pl-5 py-2 text-gray-600 border-l-2 border-gray-100 hover:border-[--primary-color] font-bold">Autonomisation Économique</a>
            </div>

            <a href="publications" class="text-xl font-black text-gray-800">Publications</a>
            <a href="contact" class="text-xl font-black text-gray-800">Contact</a>
            
            <a href="contact" class="bg-[--secondary-color] text-white text-center py-5 rounded-2xl font-black shadow-lg shadow-green-100 active:scale-95 transition-transform">
                FAIRE UN DON
            </a>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');

        btn.addEventListener('click', () => {
            const isOpening = menu.style.display !== 'block';
            
            if (isOpening) {
                menu.style.display = 'block';
                setTimeout(() => menu.classList.add('active'), 10);
            } else {
                menu.classList.remove('active');
                setTimeout(() => menu.style.display = 'none', 400);
            }
            
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        });
    });
</script>