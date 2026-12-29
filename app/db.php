<?php
// app/db.php

/**
 * Connexion PDO a la base de donnees.
 *
 * Par defaut : PostgreSQL (production).
 * Developpement local : definir WAPANDAJI_DB_DRIVER=sqlite
 * (le script start-local.ps1 le fait automatiquement).
 */

$driver = getenv('WAPANDAJI_DB_DRIVER') ?: 'pgsql';

try {
    if ($driver === 'sqlite') {
        $sqlitePath = getenv('WAPANDAJI_SQLITE_PATH')
            ?: __DIR__ . '/../storage/wapandaji.sqlite';

        if (!is_file($sqlitePath)) {
            throw new PDOException(
                "Base SQLite introuvable : $sqlitePath. Lancez start-local.ps1 pour la creer."
            );
        }

        $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON');
    } else {
        $host     = "localhost";
        $port     = "5432";
        $dbname   = "wapandaji_db";
        $user     = "postgres";
        $password = "root"; // A remplacer par votre vrai mot de passe

        // Chaine de connexion PostgreSQL (DSN)
        $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";

        // Creation de l'instance PDO
        $pdo = new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Active les erreurs SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retourne les donnees sous forme de tableau associatif
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Utilise les vraies requetes preparees de PostgreSQL
        ]);
    }
} catch (PDOException $e) {
    // En cas d'erreur, on affiche un message propre (en developpement)
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}