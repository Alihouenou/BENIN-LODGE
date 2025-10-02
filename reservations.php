<?php
require_once 'config/init.php';
require_once 'models/Reservation.php';
require_once 'models/Hotel.php';

$reservationModel = new Reservation();
$hotelModel = new Hotel();

// Gestion des filtres
$filtre_statut = $_GET['statut'] ?? '';
$filtre_hotel = $_GET['hotel'] ?? '';
$filtre_date_debut = $_GET['date_debut'] ?? '';
$filtre_date_fin = $_GET['date_fin'] ?? '';

// Récupérer les réservations avec gestion d'erreur
$reservations = [];
try {
    $reservationsData = $reservationModel->getReservationsAvecDetails();
    if (is_array($reservationsData)) {
        $reservations = $reservationsData;
    }
} catch (Exception $e) {
    error_log("Erreur chargement réservations: " . $e->getMessage());
    $_SESSION['error'] = "Erreur lors du chargement des réservations";
}

// Appliquer les filtres
if ($filtre_statut && !empty($reservations)) {
    $reservations = array_filter($reservations, function($res) use ($filtre_statut) {
        return isset($res['statut']) && $res['statut'] == $filtre_statut;
    });
}

if ($filtre_hotel && !empty($reservations)) {
    $reservations = array_filter($reservations, function($res) use ($filtre_hotel) {
        return isset($res['id_hotel']) && $res['id_hotel'] == $filtre_hotel;
    });
}

// CORRECTION : Récupérer la liste des hôtels avec gestion d'erreur améliorée
$hotels = [];
try {
    $hotels = $hotelModel->getAll();
} catch (Exception $e) {
    error_log("Erreur chargement hôtels: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservations - BENIN LODGE</title>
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
                        <li class="nav-item"><a class="nav-link text-white active" href="reservations.php"><i class="fas fa-list me-2"></i>Réservations</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="ajout-reservation.php"><i class="fas fa-plus-circle me-2"></i>Nouvelle Réservation</a></li>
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
                        <i class="fas fa-list me-2"></i>Gestion des Réservations
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="ajout-reservation.php" class="btn btn-success me-2">
                            <i class="fas fa-plus-circle me-1"></i>Nouvelle Réservation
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

                <!-- Filtres -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Statut</label>
                                <select class="form-select" name="statut">
                                    <option value="">Tous les statuts</option>
                                    <option value="confirmée" <?php echo $filtre_statut == 'confirmée' ? 'selected' : ''; ?>>Confirmées</option>
                                    <option value="en_attente" <?php echo $filtre_statut == 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                    <option value="annulée" <?php echo $filtre_statut == 'annulée' ? 'selected' : ''; ?>>Annulées</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Hôtel</label>
                                <select class="form-select" name="hotel">
                                    <option value="">Tous les hôtels</option>
                                    <?php if (!empty($hotels)): ?>
                                        <?php foreach ($hotels as $hotel): ?>
                                            <option value="<?php echo $hotel['id_hotel']; ?>" 
                                                <?php echo $filtre_hotel == $hotel['id_hotel'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($hotel['nom_hotel']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="" disabled>Aucun hôtel disponible</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Date de début</label>
                                <input type="date" class="form-control" name="date_debut" value="<?php echo htmlspecialchars($filtre_date_debut); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Date de fin</label>
                                <input type="date" class="form-control" name="date_fin" value="<?php echo htmlspecialchars($filtre_date_fin); ?>">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i>Filtrer
                                </button>
                                <a href="reservations.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-redo me-1"></i>Réinitialiser
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tableau des réservations -->
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            Liste des Réservations (<?php echo count($reservations); ?>)
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Client</th>
                                        <th>Contact</th>
                                        <th>Hôtel</th>
                                        <th>Chambre</th>
                                        <th>Arrivée</th>
                                        <th>Départ</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($reservations)): ?>
                                        <?php foreach ($reservations as $reservation): ?>
                                            <tr>
                                                <td>
                                                    #<?php echo isset($reservation['id_reservation']) ? 
                                                        str_pad($reservation['id_reservation'], 3, '0', STR_PAD_LEFT) : 'N/A'; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($reservation['nom_client'] ?? 'N/A'); ?></td>
                                                <td>
                                                    <div><?php echo htmlspecialchars($reservation['telephone_client'] ?? 'N/A'); ?></div>
                                                    <small class="text-muted"><?php echo htmlspecialchars($reservation['email_client'] ?? 'N/A'); ?></small>
                                                </td>
                                                <td><?php echo htmlspecialchars($reservation['nom_hotel'] ?? 'N/A'); ?></td>
                                                <td>
                                                    <?php echo htmlspecialchars($reservation['type_chambre'] ?? 'N/A'); ?><br>
                                                    <small class="text-muted">
                                                        <?php echo isset($reservation['tarif_nuit']) ? 
                                                            number_format($reservation['tarif_nuit'], 0, ',', ' ') . ' FCFA/nuit' : 'N/A'; ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $dateArrivee = isset($reservation['date_arrivee']) ? 
                                                        date('d/m/Y', strtotime($reservation['date_arrivee'])) : 'N/A';
                                                    echo $dateArrivee;
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $dateDepart = isset($reservation['date_depart']) ? 
                                                        date('d/m/Y', strtotime($reservation['date_depart'])) : 'N/A';
                                                    echo $dateDepart;
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $montant = $reservation['montant_total'] ?? 0;
                                                    echo number_format($montant, 0, ',', ' ') . ' FCFA';
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $statut = $reservation['statut'] ?? 'inconnu';
                                                    $badge_class = [
                                                        'confirmée' => 'bg-success',
                                                        'en_attente' => 'bg-warning', 
                                                        'annulée' => 'bg-danger'
                                                    ][$statut] ?? 'bg-secondary';
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>">
                                                        <?php echo ucfirst(str_replace('_', ' ', $statut)); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <?php if (isset($reservation['id_reservation'])): ?>
                                                            <a href="modifier-reservation.php?id=<?php echo $reservation['id_reservation']; ?>" 
                                                               class="btn btn-outline-warning" title="Modifier">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <?php if ($statut == 'en_attente'): ?>
                                                                <a href="actions/confirmer-reservation.php?id=<?php echo $reservation['id_reservation']; ?>" 
                                                                   class="btn btn-outline-success" title="Confirmer">
                                                                    <i class="fas fa-check"></i>
                                                                </a>
                                                            <?php endif; ?>
                                                            <a href="actions/annuler-reservation.php?id=<?php echo $reservation['id_reservation']; ?>" 
                                                               class="btn btn-outline-danger" title="Annuler" 
                                                               onclick="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?')">
                                                                <i class="fas fa-times"></i>
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="text-muted">N/A</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-4">
                                                <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                                <h5>Aucune réservation trouvée</h5>
                                                <p>Commencez par créer votre première réservation.</p>
                                                <a href="ajout-reservation.php" class="btn btn-primary">Créer une Réservation</a>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>