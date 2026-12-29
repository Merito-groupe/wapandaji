<?php
/**
 * Routeur pour le serveur PHP integre (developpement local uniquement).
 *
 * Le serveur integre de PHP ne lit pas .htaccess : ce fichier reproduit
 * le reecriture de .htaccess en transformant l'URL demandee en parametre
 * "url" attendu par index.php. Les fichiers reels (assets, admin/*.php...)
 * restent servis normalement.
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = is_string($path) ? $path : '/';

// Ne jamais exposer le routeur lui-meme.
if ($path === '/router.php') {
    http_response_code(404);
    exit;
}

$file = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $path);

// Fichier reel (image, CSS, page admin, script PHP...) : le serveur le gere.
if ($path !== '/' && is_file($file)) {
    return false;
}

// Reproduit la redirection .htaccess : /article.php -> /article.
// Utile pour les liens historiques du site (article.php?id=...).
if (preg_match('~^/(.+)\.php$~', $path, $matches)) {
    $path = '/' . $matches[1];
}

// URL propre (home, actions, publications...) -> index.php?url=...
$_GET['url'] = trim($path, '/');
require __DIR__ . '/index.php';
