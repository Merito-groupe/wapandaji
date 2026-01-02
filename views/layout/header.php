<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wapandaji - Pour la dignité des femmes</title>
    <link rel="icon" type="image/png" href="public/assets/img/wapandaji.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.cdnfonts.com/css/cooper-bt" rel="stylesheet">
    <style>
        :root { --primary: #62b647; --secondary: #b54d03; }
        body { font-family: 'Cooper BT', sans-serif !important; overflow-x: hidden; }
        .font-cooper-bold, h1, h2, h3, nav { font-family: 'Cooper BT', sans-serif !important; font-weight: bolder; }
        .bg-primary { background-color: var(--primary); }
        .bg-secondary { background-color: var(--secondary); }
        .text-primary { color: var(--primary); }
        .text-secondary { color: var(--secondary); }
        
        /* Style Dropdown Navbar */
        .dropdown-menu { opacity: 0; visibility: hidden; transform: translateY(15px); transition: 0.3s; }
        .dropdown-container:hover .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
    </style>
    <style>
   
    /* Titre de Section Universel */
    .section-title-container {
        text-align: center;
        margin-bottom: 3rem;
    }
    .section-title {
        font-family: 'Cooper BT', sans-serif;
        font-size: 2.5rem;
        font-weight: 900;
        color: #b54d03; /* Votre couleur secondaire */
        position: relative;
        display: inline-block;
        padding-bottom: 10px;
    }
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background-color: #62b647; /* Votre couleur primaire */
        border-radius: 2px;
    }

    /* Animation du Slider de Partenaires */
    @keyframes scrollPartners {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-250px * 12)); } /* Ajuster selon le nombre de logos */
    }

    .partner-slider-container {
        overflow: hidden;
        padding: 20px 0;
        background: #f9f9f9;
        position: relative;
        white-space: nowrap;
    }

    /* Dégradés sur les côtés pour l'effet de fondu */
    .partner-slider-container::before, 
    .partner-slider-container::after {
        content: "";
        height: 100%;
        position: absolute;
        width: 100px;
        z-index: 2;
        pointer-events: none;
    }
    .partner-slider-container::before {
        left: 0; top: 0;
        background: linear-gradient(to right, #f9f9f9 0%, transparent 100%);
    }
    .partner-slider-container::after {
        right: 0; top: 0;
        background: linear-gradient(to left, #f9f9f9 0%, transparent 100%);
    }

    .partner-track {
        display: flex;
        width: calc(250px * 24); /* Double du nombre de logos pour boucle infinie */
        animation: scrollPartners 40s linear infinite;
    }

    /* Arrêt de l'animation au survol */
    .partner-track:hover {
        animation-play-state: paused;
    }

    .partner-logo-box {
        width: 250px;
        height: 120px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 40px;
        filter: grayscale(100%);
        opacity: 0.6;
        transition: all 0.4s ease;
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
 
 
</style>
</head>
<body class="bg-white text-gray-800">
    <?php include __DIR__ . '/navbar.php'; ?>