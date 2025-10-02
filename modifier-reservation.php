<?php
require_once 'config/init.php';
require_once 'models/Reservation.php';
require_once 'models/Hotel.php';
require_once 'models/TypeChambre.php';

$reservationModel = new Reservation();
$hotelModel = new Hotel();
$typeChambreModel = new TypeChambre();

$hotels = $hotelModel->getAll();
$typesChambres = $typeChambreModel->getAll();

// Récupérer la réservation à modifier
$reservation = null;
if (isset($_GET['id'])) {
    $reservation = $reservationModel->getById($_GET['id']);
}

if (!$reservation) {
    $_SESSION['error'] = "Réservation non trouvée!";
    header('Location: reservations.php');
    exit();
}

// Traitement du formulaire
if ($_POST) {
    try {
        $data = [
            'nom_client' => $_POST['nom_client'],
            'telephone_client' => $_POST['telephone_client'],
            'email_client' => $_POST['email_client'],
            'id_hotel' => $_POST['id_hotel'],
            'id_type' => $_POST['id_type'], // CORRECTION: id_type
            'date_arrivee' => $_POST['date_arrivee'],
            'date_depart' => $_POST['date_depart'],
            'statut' => $_POST['statut']
        ];

        $reservationModel->update($_GET['id'], $data);
        $_SESSION['success'] = "Réservation modifiée avec succès!";
        header('Location: reservations.php');
        exit();
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Réservation - BENIN LODGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse text-white">
                <div class="position-sticky pt-3">
                    <div class="sidebar-brand p-3">
                        <h4 class="mb-0"><i class="fas fa-hotel me-2"></i>BENIN LODGE</h4>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-white" href="index.php"><i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="reservations.php"><i class="fas fa-list me-2"></i>Réservations</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="ajout-reservation.php"><i class="fas fa-plus-circle me-2"></i>Nouvelle Réservation</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="hotels.php"><i class="fas fa-building me-2"></i>Hôtels</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="chambres.php"><i class="fas fa-bed me-2"></i>Types de Chambres</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="statistiques.php"><i class="fas fa-chart-bar me-2"></i>Statistiques</a></li>
                    </ul>
                </div>
            </nav>

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background-color: #f8f9fc;">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #1e3c72;"><i class="fas fa-edit me-2"></i>Modifier Réservation</h1>
                    <a href="reservations.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Retour</a>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <div class="card shadow">
                    <div class="card-header bg-warning text-white">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-edit me-2"></i>Modification Réservation #<?php echo $reservation['id_reservation']; ?></h6>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nom complet *</label>
                                    <input type="text" class="form-control" name="nom_client" value="<?php echo htmlspecialchars($reservation['nom_client']); ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Téléphone *</label>
                                    <input type="tel" class="form-control" name="telephone_client" value="<?php echo htmlspecialchars($reservation['telephone_client']); ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email_client" value="<?php echo htmlspecialchars($reservation['email_client']); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Hôtel *</label>
                                    <select class="form-select" name="id_hotel" required>
                                        <?php foreach ($hotels as $hotel): ?>
                                            <option value="<?php echo $hotel['id_hotel']; ?>" <?php echo $hotel['id_hotel'] == $reservation['id_hotel'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($hotel['nom_hotel']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Type de chambre *</label>
                                    <select class="form-select" name="id_type" required> <!-- CORRECTION: id_type -->
                                        <?php foreach ($typesChambres as $chambre): ?>
                                            <option value="<?php echo $chambre['id_type']; ?>" 
                                                    data-prix="<?php echo $chambre['tarif_nuit']; ?>"
                                                    <?php echo $chambre['id_type'] == $reservation['id_type'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($chambre['nom_type'] . ' - ' . number_format($chambre['tarif_nuit'], 0, ',', ' ') . ' FCFA/nuit'); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Date d'arrivée *</label>
                                    <input type="date" class="form-control" name="date_arrivee" value="<?php echo $reservation['date_arrivee']; ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Date de départ *</label>
                                    <input type="date" class="form-control" name="date_depart" value="<?php echo $reservation['date_depart']; ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Statut *</label>
                                    <select class="form-select" name="statut" required>
                                        <option value="en_attente" <?php echo $reservation['statut'] == 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                        <option value="confirmée" <?php echo $reservation['statut'] == 'confirmée' ? 'selected' : ''; ?>>Confirmée</option>
                                        <option value="annulée" <?php echo $reservation['statut'] == 'annulée' ? 'selected' : ''; ?>>Annulée</option>
                                    </select>
                                </div>
                                <!-- Affichage du calcul -->
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <strong>Calcul automatique :</strong><br>
                                        Nombre de nuits: <span id="nombre_nuits"><?php echo $reservation['nombre_nuits'] ?? 0; ?></span> | 
                                        Montant total: <span id="montant_total"><?php echo number_format($reservation['montant_total'] ?? 0, 0, ',', ' '); ?></span> FCFA
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Enregistrer</button>
                                <a href="reservations.php" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Calcul automatique du montant
        function calculerMontant() {
            const dateArrivee = new Date(document.querySelector('input[name="date_arrivee"]').value);
            const dateDepart = new Date(document.querySelector('input[name="date_depart"]').value);
            const selectChambre = document.querySelector('select[name="id_type"]'); // CORRECTION: id_type
            const tarifNuit = parseFloat(selectChambre.options[selectChambre.selectedIndex].getAttribute('data-prix'));
            
            if (dateArrivee && dateDepart && !isNaN(tarifNuit)) {
                const differenceTemps = dateDepart.getTime() - dateArrivee.getTime();
                const nombreNuits = Math.ceil(differenceTemps / (1000 * 3600 * 24));
                const montantTotal = nombreNuits * tarifNuit;
                
                document.getElementById('nombre_nuits').textContent = nombreNuits;
                document.getElementById('montant_total').textContent = montantTotal.toLocaleString('fr-FR');
            }
        }
        
        document.querySelector('input[name="date_arrivee"]').addEventListener('change', calculerMontant);
        document.querySelector('input[name="date_depart"]').addEventListener('change', calculerMontant);
        document.querySelector('select[name="id_type"]').addEventListener('change', calculerMontant); // CORRECTION: id_type
    </script>
</body>
</html>