<?php
/**
 * Initialise la base SQLite de developpement local.
 * Usage : php -c php-local.ini dev/init-db.php
 * Le script est idempotent : il ne recree pas les donnees deja presentes.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Script reserve a la ligne de commande.\n");
}

$root = dirname(__DIR__);
$dbPath = getenv('WAPANDAJI_SQLITE_PATH') ?: $root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'wapandaji.sqlite';
$storageDir = dirname($dbPath);

if (!is_dir($storageDir) && !mkdir($storageDir, 0777, true) && !is_dir($storageDir)) {
    exit("Impossible de creer le dossier : $storageDir\n");
}

$pdo = new PDO('sqlite:' . $dbPath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec(<<<SQL
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    codeagent TEXT NOT NULL UNIQUE,
    noms_complet TEXT NOT NULL,
    mail TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS publications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    contenu TEXT NOT NULL DEFAULT '',
    image_couverture TEXT,
    type_contenu TEXT NOT NULL DEFAULT 'actualite',
    fichier_pdf TEXT,
    video_url TEXT,
    auteur_id TEXT,
    date_publication DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    bailleur TEXT,
    categorie TEXT,
    periode TEXT,
    description TEXT,
    image TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages_contact (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    email TEXT NOT NULL,
    sujet TEXT,
    message TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
SQL);

// --- Compte administrateur de demonstration -------------------------------
$nbUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($nbUsers === 0) {
    $stmt = $pdo->prepare('INSERT INTO users (codeagent, noms_complet, mail, password) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        'ADMIN',
        'Administrateur Wapandaji',
        'admin@wapandaji.org',
        password_hash('admin123', PASSWORD_DEFAULT),
    ]);
    echo "Compte admin cree : ADMIN / admin123\n";
}

// --- Publications de demonstration ---------------------------------------
$nbPublications = (int) $pdo->query('SELECT COUNT(*) FROM publications')->fetchColumn();
if ($nbPublications === 0) {
    $publications = [
        [
            'titre' => "Autonomisation economique des femmes de Kalemie",
            'contenu' => "<h2>Un pas vers l'autonomie</h2><p>Grace a nos ateliers de couture et de gestion, les femmes de Kalemie developpent leurs activites generatrices de revenus et renforcent leur autonomie financiere.</p><p>Ce projet accompagne plus de 120 femmes dans la creation de petites entreprises solidaires.</p>",
            'image' => 'public/assets/img/projet-femme.png',
            'type' => 'actualite',
            'pdf' => null,
            'video' => null,
            'date' => date('Y-m-d H:i:s', strtotime('-2 days')),
        ],
        [
            'titre' => "Lutte contre les violences basees sur le genre",
            'contenu' => "<h2>Proteger et accompagner</h2><p>Nos equipes animent des sessions de sensibilisation communautaire et offrent un accompagnement psychologique et juridique aux survivantes de violences.</p><p>Un reseau de relais communautaires assure la prevention dans les villages environnants.</p>",
            'image' => 'public/assets/img/hero1.jpg',
            'type' => 'actualite',
            'pdf' => null,
            'video' => null,
            'date' => date('Y-m-d H:i:s', strtotime('-5 days')),
        ],
        [
            'titre' => "Securite alimentaire et resilience des menages",
            'contenu' => "<h2>Cultiver l'avenir</h2><p>Distribution de semences ameliorees, formation aux techniques agroecologiques et creation de champs-ecoles accompagnent les productrices de la province du Tanganyika.</p>",
            'image' => 'public/assets/img/hero2.jpg',
            'type' => 'actualite',
            'pdf' => null,
            'video' => null,
            'date' => date('Y-m-d H:i:s', strtotime('-9 days')),
        ],
    ];

    $stmt = $pdo->prepare('INSERT INTO publications (titre, contenu, image_couverture, type_contenu, fichier_pdf, video_url, auteur_id, date_publication)
                           VALUES (:titre, :contenu, :image, :type, :pdf, :video, :auteur, :date)');
    foreach ($publications as $p) {
        $stmt->execute([
            ':titre' => $p['titre'],
            ':contenu' => $p['contenu'],
            ':image' => $p['image'],
            ':type' => $p['type'],
            ':pdf' => $p['pdf'],
            ':video' => $p['video'],
            ':auteur' => 'ADMIN',
            ':date' => $p['date'],
        ]);
    }
    echo "3 publications de demonstration creees.\n";
}

// --- Projets de demonstration --------------------------------------------
$nbProjets = (int) $pdo->query('SELECT COUNT(*) FROM projets')->fetchColumn();
if ($nbProjets === 0) {
    $projets = [
        ['titre' => "Autonomisation economique des femmes", 'bailleur' => 'FAO', 'categorie' => 'Autonomisation', 'periode' => '2023 - 2025', 'description' => "Appui aux activites generatrices de revenus des femmes.", 'image' => 'public/assets/img/projet-couture.png'],
        ['titre' => "Lutte contre les violences basees sur le genre", 'bailleur' => 'GIZ', 'categorie' => 'Protection', 'periode' => '2024 - 2026', 'description' => "Sensibilisation, prevention et prise en charge des survivantes.", 'image' => 'public/assets/img/impact-image1.jpg'],
        ['titre' => "Securite alimentaire et resilience", 'bailleur' => 'PAM', 'categorie' => 'Agriculture', 'periode' => '2022 - 2024', 'description' => "Champs-ecoles et appui aux productrices agricoles.", 'image' => 'public/assets/img/impact-image2.jpg'],
        ['titre' => "Education et leadership des jeunes filles", 'bailleur' => 'UNICEF', 'categorie' => 'Education', 'periode' => '2025 - 2027', 'description' => "Maintien des filles a l'ecole et clubs de leadership.", 'image' => 'public/assets/img/impact-image3.jpg'],
    ];
    $stmt = $pdo->prepare('INSERT INTO projets (titre, bailleur, categorie, periode, description, image) VALUES (:titre, :bailleur, :categorie, :periode, :description, :image)');
    foreach ($projets as $p) {
        $stmt->execute($p);
    }
    echo "4 projets de demonstration crees.\n";
}

// --- Message de contact de demonstration ---------------------------------
$nbMessages = (int) $pdo->query('SELECT COUNT(*) FROM messages_contact')->fetchColumn();
if ($nbMessages === 0) {
    $pdo->prepare('INSERT INTO messages_contact (nom, email, sujet, message) VALUES (?, ?, ?, ?)')->execute([
        'Visiteur de test',
        'visiteur@example.com',
        'Demande d information',
        'Ce message a ete insere par le script d initialisation local.',
    ]);
}

echo "Base SQLite prete : $dbPath\n";
