<?php
session_start();
session_destroy(); // Détruit toutes les données de session
header("Location: /../connexion"); // Retour au login
exit();