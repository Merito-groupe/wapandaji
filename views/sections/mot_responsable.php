<style>
    /* Section Principale avec Background Image */
    .director-section {
        position: relative;
        background: url('public/assets/img/bgresponsable.png') no-repeat center center fixed;
        background-size: cover;
        overflow: hidden;
    }

    /* Overlay sombre pour faire ressortir le verre */
    .director-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1;
    }

    /* Effet Glassmorphism */
    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        z-index: 2;
    }

    /* Style du cadre décoratif derrière l'image */
    .image-frame-deco {
        position: absolute;
        top: 20px;
        left: 20px;
        width: 100%;
        height: 100%;
        border: 4px solid #62b647; /* Vert Wapandaji */
        border-radius: 1.5rem;
        z-index: 0;
        transition: all 0.4s ease;
    }

    .image-container:hover .image-frame-deco {
        transform: translate(-10px, -10px);
        border-color: #b54d03; /* Marron Wapandaji au survol */
    }

    .director-photo {
        position: relative;
        z-index: 1;
        border-radius: 1.5rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
    }
</style>

<section class="director-section py-20 px-6">
    <div class="container mx-auto relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-16">
            
            <div class="w-full lg:w-3/5 glass-card p-8 md:p-12 rounded-[2rem] text-white">
                <div class="inline-block px-4 py-1  rounded-full text-xs font-bold uppercase tracking-widest mb-6">
                    - Le Mot de la Coordonnatrice
                </div>
                
                <h2 class="text-4xl font-black mb-6 leading-tight">
                    Porter l'espoir au cœur des <br>
                    <span class="text-[#facc15]">communautés locales</span>
                </h2>

                <div class="space-y-6 text-gray-100 leading-relaxed text-lg">
                    <p>
                        "Depuis notre création en 2001, notre mission est restée inchangée : servir de pont pour le développement durable en République Démocratique du Congo. Nous croyons fermement que chaque intervention doit être ancrée dans les besoins réels des populations pour générer un impact durable et transformer des vies."
                    </p>
                    <p>
                        "À travers l'éducation, la santé et la protection de l'environnement, Wapandaji s'engage quotidiennement aux côtés des plus vulnérables. Ensemble, avec nos partenaires, nous bâtissons un avenir où la dignité humaine est au centre de chaque action."
                    </p>
                </div>

                <div class="mt-10 border-t border-white/20 pt-6">
                    <h4 class="text-2xl font-bold text-white">Madame KUNGWA ASSA Albertine</h4>
                    <p class="text-[#E9F0E7FF] font-medium">Lauréate du Lukuga Award 2024 - Meilleure femme leader</p>
                </div>
            </div>

            <div class="w-full lg:w-2/5 flex justify-center">
                <div class="relative image-container w-full max-w-[400px]">
                    <div class="image-frame-deco"></div>
                    
                    <img src="public/assets/img/directrice.png" 
                         alt="Directrice Wapandaji" 
                         class="director-photo w-full h-[500px] object-cover bg-gray-200">
                    
                    <div class="absolute -bottom-4 -right-4 bg-white p-4 rounded-2xl shadow-xl z-20 hidden md:block">
                        <div class="flex items-center gap-3">
                            <div class="bg-[#b54d03] text-white p-2 rounded-lg italic">
                                24 ans
                            </div>
                            <span class="text-gray-800 font-bold text-sm">D'engagement social</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>