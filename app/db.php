<?php
// app/db.php

$host     = "localhost";
$port     = "5432";
$dbname   = "wapandaji_db";
$user     = "postgres";
$password = "root"; // À remplacer par votre vrai mot de passe

try {
    // Chaîne de connexion PostgreSQL (DSN)
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    
    // Création de l'instance PDO
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Active les erreurs SQL
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retourne les données sous forme de tableau associatif
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Utilise les vraies requêtes préparées de PostgreSQL
    ]);

} catch (PDOException $e) {
    // En cas d'erreur, on affiche un message propre (en développement)
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}