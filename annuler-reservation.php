<?php
require_once __DIR__ . '/../config/init.php';

if (isset($_GET['id'])) {
    try {
        $reservationModel = new Reservation();
        $success = $reservationModel->changerStatut($_GET['id'], 'annulée');
        
        if ($success) {
            $_SESSION['success'] = "Réservation #" . $_GET['id'] . " annulée avec succès!";
        } else {
            throw new Exception("Impossible d'annuler la réservation");
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur lors de l'annulation: " . $e->getMessage();
    }
} else {
    $_SESSION['error'] = "ID de réservation manquant!";
}

header('Location: ../reservations.php');
exit();
?>