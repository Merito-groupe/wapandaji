<?php
class HomeController {
    public function index() {
        // Données statistiques "en dur" pour le moment (simulant la DB)
        $stats = [
            ['label' => 'Filles Sensibilisées', 'nombre' => 1250],
            ['label' => 'Clubs Scolaires', 'nombre' => 45],
            ['label' => 'Femmes Autonomisées', 'nombre' => 320]
        ];

        // Charger la vue
        require_once 'views/home.php';
    }
}