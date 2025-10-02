<?php
require_once __DIR__ . '/../config/init.php';

if (isset($_GET['id'])) {
    try {
        $reservationModel = new Reservation();
        $success = $reservationModel->changerStatut($_GET['id'], 'confirmée');
        
        if ($success) {
            $_SESSION['success'] = "Réservation #" . $_GET['id'] . " confirmée avec succès!";
        } else {
            throw new Exception("Impossible de confirmer la réservation");
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur lors de la confirmation: " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "ID de réservation manquant!";
}

header('Location: ../reservations.php');
exit();
?>