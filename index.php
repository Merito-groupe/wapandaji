<?php


// 1. Inclusion de la base de données
require_once __DIR__ . '/app/db.php';

// 2. Récupération de l'URL virtuelle
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'home';
if ($url === '') {
    $url = 'home';
}

// 3. Tableau des routes (Nom de l'URL => Chemin physique du fichier)
$routes = [
    'home'         => 'views/home.php',
    'actions'      => 'views/actions.php',
    'actualites'   => 'views/actualites.php',
    'article' => 'views/pages/article.php',
    'contact'      => 'views/contact.php',
    'a_propos'      => 'views/a_propos.php',
    'faire_un_don'  => 'views/faire-un-don.php',
    'publications' => 'views/pages/publications.php',
    'connexion'    => 'connexion.php',
    'process_login' => 'process_login.php'
];

// 4. Logique d'affichage
if (array_key_exists($url, $routes)) {
    $viewPath = $routes[$url];
    $pageTitle = ucfirst($url);

    // CAS A : Pages de traitement ou pages spéciales (SANS Header/Footer)
    if ($url === 'connexion' || $url === 'process_login') {
        if (file_exists(__DIR__ . '/' . $viewPath)) {
            require_once __DIR__ . '/' . $viewPath;
        } else {
            die("Erreur critique : Le fichier $viewPath est introuvable.");
        }
    }
    // CAS B : Pages publiques standards (AVEC Header/Footer)
    else {
        require_once 'views/layout/header.php';

        if (file_exists(__DIR__ . '/' . $viewPath)) {
            require_once __DIR__ . '/' . $viewPath;
        } else {
            echo "<div class='p-20 text-center'>La vue de la page <b>$url</b> est manquante.</div>";
        }

        require_once 'views/layout/footer.php';
    }
} else {
    // CAS C : 404 Not Found
    http_response_code(404);
    if (file_exists('views/404.php')) {
        require_once 'views/404.php';
    } else {
        echo "<h1>404 - Page non trouvée</h1>";
    }
}
