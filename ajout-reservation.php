<?php
require_once 'config/init.php';
require_once 'models/Hotel.php';
require_once 'models/TypeChambre.php';
require_once 'models/Reservation.php';

$hotelModel = new Hotel();
$typeChambreModel = new TypeChambre();
$reservationModel = new Reservation();

// Récupération des données
$hotels = $hotelModel->getAll();
$typesChambres = $typeChambreModel->getAll();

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

        $reservationModel->create($data);
        $_SESSION['success'] = "Réservation créée avec succès!";
        header('Location: reservations.php');
        exit();
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur lors de la création: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Réservation - BENIN LODGE</title>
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
                        <li class="nav-item"><a class="nav-link text-white active" href="ajout-reservation.php"><i class="fas fa-plus-circle me-2"></i>Nouvelle Réservation</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="hotels.php"><i class="fas fa-building me-2"></i>Hôtels</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="chambres.php"><i class="fas fa-bed me-2"></i>Types de Chambres</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="statistiques.php"><i class="fas fa-chart-bar me-2"></i>Statistiques</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background-color: #f8f9fc;">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #1e3c72;">
                        <i class="fas fa-plus-circle me-2"></i>Nouvelle Réservation
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="reservations.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour
                        </a>
                    </div>
                </div>

                <!-- Messages d'alerte -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow mb-4">
                            <div class="card-header bg-primary text-white">
                                <h6 class="m-0 font-weight-bold">
                                    <i class="fas fa-info-circle me-2"></i>Enregistrer une nouvelle réservation
                                </h6>
                            </div>
                            <div class="card-body">
                                <form method="POST" id="formReservation">
                                    <!-- Informations du Client -->
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-user me-2"></i>Informations du Client
                                    </h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label">Nom complet *</label>
                                            <input type="text" class="form-control" name="nom_client" placeholder="Ex: AGBODJAN Koffi M" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Téléphone *</label>
                                            <input type="tel" class="form-control" name="telephone_client" placeholder="Ex: +229 97 12 34 56" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email_client" placeholder="client@email.com">
                                        </div>
                                    </div>

                                    <!-- Détails de la Réservation -->
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-bed me-2"></i>Détails de la Réservation
                                    </h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label">Hôtel *</label>
                                            <select class="form-select" name="id_hotel" required>
                                                <option value="">-- Sélectionner un hôtel --</option>
                                                <?php if (!empty($hotels)): ?>
                                                    <?php foreach ($hotels as $hotel): ?>
                                                        <option value="<?php echo $hotel['id_hotel']; ?>">
                                                            <?php echo htmlspecialchars($hotel['nom_hotel'] . ' (' . $hotel['ville'] . ') - ' . $hotel['etoiles'] . '⭐'); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <option value="" disabled>Aucun hôtel disponible</option>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Type de chambre *</label>
                                            <select class="form-select" name="id_type" required> <!-- CORRECTION: id_type -->
                                                <option value="">-- Sélectionner le type --</option>
                                                <?php if (!empty($typesChambres)): ?>
                                                    <?php foreach ($typesChambres as $chambre): ?>
                                                        <option value="<?php echo $chambre['id_type']; ?>" 
                                                                data-prix="<?php echo $chambre['tarif_nuit']; ?>">
                                                            <?php echo htmlspecialchars($chambre['nom_type'] . ' - ' . number_format($chambre['tarif_nuit'], 0, ',', ' ') . ' FCFA/nuit - ' . $chambre['capacite_personnes'] . ' pers.'); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <option value="" disabled>Aucun type de chambre disponible</option>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Période de séjour -->
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-calendar-alt me-2"></i>Période de séjour
                                    </h6>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-4">
                                            <label class="form-label">Date d'arrivée *</label>
                                            <input type="date" class="form-control" name="date_arrivee" required min="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Date de départ *</label>
                                            <input type="date" class="form-control" name="date_depart" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Statut</label>
                                            <select class="form-select" name="statut">
                                                <option value="en_attente">En attente</option>
                                                <option value="confirmée">Confirmée</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Affichage du calcul -->
                                    <div class="alert alert-info">
                                        <strong>Calcul automatique :</strong><br>
                                        Nombre de nuits: <span id="nombre_nuits">0</span> | 
                                        Montant total: <span id="montant_total">0</span> FCFA
                                    </div>

                                    <!-- Actions -->
                                    <div class="d-flex justify-content-between mt-4">
                                        <a href="reservations.php" class="btn btn-outline-secondary">
                                            <i class="fas fa-times me-1"></i>Annuler
                                        </a>
                                        <div>
                                            <button type="submit" class="btn btn-warning me-2">
                                                <i class="fas fa-clock me-1"></i>Enregistrer en attente
                                            </button>
                                            <button type="submit" class="btn btn-success" name="statut" value="confirmée">
                                                <i class="fas fa-check me-1"></i>Enregistrer et confirmer
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar d'aide -->
                    <div class="col-lg-4">
                        <div class="card shadow">
                            <div class="card-header bg-info text-white">
                                <h6 class="m-0 font-weight-bold">
                                    <i class="fas fa-question-circle me-2"></i>Aide et Conseils
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($typesChambres)): ?>
                                    <h6>Types de chambres disponibles :</h6>
                                    <ul class="list-unstyled small">
                                        <?php foreach ($typesChambres as $chambre): ?>
                                            <li>
                                                <strong><?php echo htmlspecialchars($chambre['nom_type']); ?></strong> - 
                                                <?php echo $chambre['capacite_personnes']; ?> personnes - 
                                                <?php echo number_format($chambre['tarif_nuit'], 0, ',', ' '); ?> FCFA/nuit
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Aucun type de chambre disponible
                                    </div>
                                <?php endif; ?>
                                
                                <h6 class="mt-3">Politiques de réservation :</h6>
                                <ul class="list-unstyled small">
                                    <li>✓ Réservation minimum : 1 nuit</li>
                                    <li>✓ Annulation gratuite 24h avant</li>
                                    <li>✓ Confirmation par SMS/Email</li>
                                    <li>✓ Paiement à l'arrivée accepté</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Calcul automatique des dates et du montant
        function calculerMontant() {
            const dateArrivee = new Date(document.querySelector('input[name="date_arrivee"]').value);
            const dateDepart = new Date(document.querySelector('input[name="date_depart"]').value);
            const selectChambre = document.querySelector('select[name="id_type"]'); // CORRECTION: id_type
            const tarifNuit = parseFloat(selectChambre.options[selectChambre.selectedIndex]?.getAttribute('data-prix') || 0);
            
            if (dateArrivee && dateDepart && !isNaN(tarifNuit) && tarifNuit > 0) {
                const differenceTemps = dateDepart.getTime() - dateArrivee.getTime();
                const nombreNuits = Math.ceil(differenceTemps / (1000 * 3600 * 24));
                const montantTotal = nombreNuits * tarifNuit;
                
                document.getElementById('nombre_nuits').textContent = nombreNuits;
                document.getElementById('montant_total').textContent = montantTotal.toLocaleString('fr-FR');
            } else {
                document.getElementById('nombre_nuits').textContent = '0';
                document.getElementById('montant_total').textContent = '0';
            }
        }
        
        // Événements pour le calcul automatique
        document.querySelector('input[name="date_arrivee"]').addEventListener('change', function() {
            const departInput = document.querySelector('input[name="date_depart"]');
            if (this.value && (!departInput.value || departInput.value <= this.value)) {
                const arrivee = new Date(this.value);
                arrivee.setDate(arrivee.getDate() + 1);
                departInput.min = arrivee.toISOString().split('T')[0];
                if (!departInput.value) {
                    departInput.value = arrivee.toISOString().split('T')[0];
                }
            }
            calculerMontant();
        });
        
        document.querySelector('input[name="date_depart"]').addEventListener('change', calculerMontant);
        document.querySelector('select[name="id_type"]').addEventListener('change', calculerMontant); // CORRECTION: id_type
        
        // Initialisation au chargement
        document.addEventListener('DOMContentLoaded', calculerMontant);
    </script>
</body>
</html>