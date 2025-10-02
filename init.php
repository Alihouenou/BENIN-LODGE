<?php
// Configuration de base
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Définir le chemin de base
define('BASE_PATH', __DIR__ . '/..');

// Inclure les classes avec chemins absolus
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/models/Model.php';
require_once BASE_PATH . '/models/Reservation.php';
require_once BASE_PATH . '/models/Hotel.php';
require_once BASE_PATH . '/models/TypeChambre.php';

// Timezone
date_default_timezone_set('Africa/Porto-Novo');
?>