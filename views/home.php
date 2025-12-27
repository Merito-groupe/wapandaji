<?php 
// views/home.php

// 1. Inclusion de la section HERO (Slider)
include 'sections/hero.php';

// --- CONFIGURATION PARTENAIRES ---
$baseUrl = "/wapandaji/"; 
$partnerDir = "public/assets/img/partener/";
$fullPath = $baseUrl . $partnerDir;

$partner_logos = ["cimic.png", "pnmls.png", "caritas.png", "fao.png", "giz.png", "acted.png", "ffc.png", "ue.png", "ciat.png"];
$count = count($partner_logos);
?>

<style>
    /* Section compacte */
    .partner-section {
        padding: 20px 0; /* Réduit de 80px à 20px */
        background: #FFFFFFFF;
    }

    .section-title-container {
        text-align: center;
        margin-bottom: 1.5rem; /* Réduit de 4rem à 1.5rem */
    }

    .section-title {
        font-size: 1.8rem; /* Un peu plus petit pour gagner de la place */
        font-weight: 800;
        color: #b54d03;
        position: relative;
        display: inline-block;
        padding-bottom: 8px;
        background: #FFFFFFFF;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 50px;
        height: 3px;
        background-color: #62b647;
    }

    /* Slider compact */
    .partner-slider-container {
        overflow: hidden;
        padding: 10px 0; /* Padding interne réduit au minimum */
        position: relative;
        display: flex;
        align-items: center;
        background: #FFFFFFFF;
    }

    @keyframes scrollPartners {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-180px * <?php echo $count; ?>)); }
    }

    .partner-track {
        display: flex;
        width: calc(180px * <?php echo $count * 2; ?>);
        animation: scrollPartners 20s linear infinite;
    }

    .partner-logo-box {
        width: 180px; /* Largeur réduite de 250px à 180px */
        height: 80px;  /* Hauteur réduite de 120px à 80px */
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 20px;
        filter: grayscale(100%);
        opacity: 0.6;
        transition: 0.3s;
    }

    .partner-logo-box:hover {
        filter: grayscale(0%);
        opacity: 1;
    }

    .partner-logo-box img {
        max-width: 100%;
        max-height: 60px; /* Logos plus petits */
        object-fit: contain;
    }

    /* Effet de fondu plus discret */
    .partner-slider-container::before, .partner-slider-container::after {
        content: ""; height: 100%; position: absolute; width: 50px; z-index: 10; pointer-events: none;
    }
    .partner-slider-container::before { left: 0; background: linear-gradient(to right, white, transparent); }
    .partner-slider-container::after { right: 0; background: linear-gradient(to left, white, transparent); }
</style>

<section class="partner-section">
    <div class="section-title-container">
        <h2 class="section-title">Nos Partenaires</h2>
    </div>

    <div class="partner-slider-container">
        <div class="partner-track">
            <?php 
            $display_logos = array_merge($partner_logos, $partner_logos);
            foreach ($display_logos as $logo): 
                $imageSrc = $fullPath . $logo;
            ?>
                <div class="partner-logo-box">
                    <img src="<?php echo $imageSrc; ?>" alt="Logo <?php echo $logo; ?>" onerror="this.parentElement.style.display='none';">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
// 2. Inclusion de la section STATS
include 'sections/stats.php';
include 'sections/mot_responsable.php';
include 'sections/actualites_recents.php';
include 'sections/secteurs_prioritaires.php';


?>