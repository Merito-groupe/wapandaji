// --- SECTION PARTENAIRES ---
// On définit la base URL pour éviter les erreurs de dossier parent/enfant

<?php


$baseUrl = "/wapandaji/"; 
$partnerDir = "public/assets/img/partener/";
$fullPath = $baseUrl . $partnerDir;

$partner_logos = [
    "cimic.png", "pnmls.png", "caritas.png", "fao.png", 
    "giz.png", "acted.png", "ffc.png", "ue.png", "ciat.png"
];

$count = count($partner_logos);
?>

<style>
    /* Titre de Section Réutilisable */
    .section-title-container {
        text-align: center;
        margin-bottom: 4rem;
        margin-top: 3rem;
    }
    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #b54d03; /* Marron/Orange Wapandaji */
        position: relative;
        display: inline-block;
        padding-bottom: 15px;
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background-color: #62b647; /* Vert Wapandaji */
        border-radius: 2px;
    }

    /* Animation Scroll Infini */
    @keyframes scrollPartners {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-250px * <?php echo $count; ?>)); }
    }

    .partner-slider-container {
        overflow: hidden;
        padding: 40px 0;
        background: #ffffff;
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Effet de fondu sur les côtés */
    .partner-slider-container::before, 
    .partner-slider-container::after {
        content: "";
        height: 100%;
        position: absolute;
        width: 150px;
        z-index: 10;
        pointer-events: none;
    }
    .partner-slider-container::before {
        left: 0; top: 0;
        background: linear-gradient(to right, white 20%, transparent 100%);
    }
    .partner-slider-container::after {
        right: 0; top: 0;
        background: linear-gradient(to left, white 20%, transparent 100%);
    }

    .partner-track {
        display: flex;
        width: calc(250px * <?php echo $count * 2; ?>);
        animation: scrollPartners 25s linear infinite;
    }

    .partner-track:hover {
        animation-play-state: paused;
    }

    .partner-logo-box {
        width: 250px;
        height: 120px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0 40px;
        filter: grayscale(100%);
        opacity: 0.5;
        transition: all 0.5s ease;
    }

    .partner-logo-box:hover {
        filter: grayscale(0%);
        opacity: 1;
        transform: scale(1.1);
    }

    .partner-logo-box img {
        max-width: 100%;
        max-height: 80px;
        object-fit: contain;
    }

    .hidden-text {
        display: none;
        color: #9ca3af;
        font-weight: bold;
        font-size: 0.75rem;
        text-transform: uppercase;
        margin-top: 5px;
    }
</style>

<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="section-title-container">
            <h2 class="section-title">Nos Partenaires</h2>
            <p style="color: #6b7280; font-style: italic; margin-top: 0.5rem;">Ils nous soutiennent dans nos missions</p>
        </div>
    </div>

    <div class="partner-slider-container">
        <div class="partner-track">
            <?php 
            // On double la liste pour l'effet infini
            $display_logos = array_merge($partner_logos, $partner_logos);
            foreach ($display_logos as $logo): 
                $imageSrc = $fullPath . $logo;
            ?>
                <div class="partner-logo-box">
                    <img src="<?php echo $imageSrc; ?>" 
                         alt="Logo <?php echo $logo; ?>"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    
                    <span class="hidden-text">
                        <?php echo str_replace('.png', '', $logo); ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>