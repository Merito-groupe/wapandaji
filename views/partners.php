<?php
$baseUrl = "/"; 
$partnerDir = "public/assets/img/partener/";
$fullPath = $baseUrl . $partnerDir;

$partner_logos = [
    "cimic.png", "pnmls.png", "caritas.png", "fao.png", 
    "giz.png", "acted.png", "ffc.png", "ue.png", "ciat.png"
];

$count = count($partner_logos);
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.cdnfonts.com/css/cooper-bt" rel="stylesheet">

<style>
    /* Intégration de la police Cooper Black */
    .partner-section {
        font-family: 'Cooper BT', 'Cooper Black', serif;
    }

    /* Titre de Section : Marges réduites */
    .section-title-container {
        text-align: center;
        margin-bottom: 1.5rem; /* Réduit de 4rem */
        margin-top: 1rem;    /* Réduit de 3rem */
    }
    .section-title {
        font-size: 2rem;     /* Légèrement réduit */
        font-weight: 800;
        color: #b54d03;
        position: relative;
        display: inline-block;
        padding-bottom: 8px; /* Réduit de 15px */
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background-color: #62b647;
        border-radius: 2px;
    }

    /* Animation Scroll Infini */
    @keyframes scrollPartners {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-180px * <?php echo $count; ?>)); }
    }

    .partner-slider-container {
        overflow: hidden;
        padding: 15px 0; /* Réduit de 40px */
        background: #ffffff;
        position: relative;
        display: flex;
        align-items: center;
    }

    /* Effet de fondu réduit */
    .partner-slider-container::before, 
    .partner-slider-container::after {
        content: "";
        height: 100%;
        position: absolute;
        width: 80px; /* Réduit de 150px */
        z-index: 10;
        pointer-events: none;
    }
    .partner-slider-container::before {
        left: 0; top: 0;
        background: linear-gradient(to right, white 10%, transparent 100%);
    }
    .partner-slider-container::after {
        right: 0; top: 0;
        background: linear-gradient(to left, white 10%, transparent 100%);
    }

    .partner-track {
        display: flex;
        width: calc(180px * <?php echo $count * 2; ?>); /* Largeur boîte réduite de 250 à 180 */
        animation: scrollPartners 20s linear infinite;
    }

    .partner-track:hover {
        animation-play-state: paused;
    }

    .partner-logo-box {
        width: 180px;  /* Réduit de 250px */
        height: 80px;  /* Réduit de 120px */
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0 20px; /* Réduit de 40px */
        filter: grayscale(100%);
        opacity: 0.6;
        transition: all 0.4s ease;
    }

    .partner-logo-box:hover {
        filter: grayscale(0%);
        opacity: 1;
        transform: scale(1.05);
    }

    .partner-logo-box img {
        max-width: 100%;
        max-height: 55px; /* Réduit de 80px */
        object-fit: contain;
    }

    .hidden-text {
        display: none;
        color: #9ca3af;
        font-weight: bold;
        font-size: 0.65rem;
        text-transform: uppercase;
        margin-top: 3px;
    }
</style>

<section class="py-8 bg-white partner-section"> <div class="container mx-auto px-4">
        <div class="section-title-container">
            <h2 class="section-title">Nos Partenaires</h2>
            <p style="color: #6b7280; font-style: italic; margin-top: 0.2rem; font-size: 0.9rem;">Ils nous soutiennent dans nos missions</p>
        </div>
    </div>

    <div class="partner-slider-container">
        <div class="partner-track">
            <?php 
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