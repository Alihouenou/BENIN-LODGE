<?php
require_once 'config/init.php';
require_once 'models/Reservation.php';
require_once 'models/Hotel.php';

$reservationModel = new Reservation();
$hotelModel = new Hotel();

// Récupérer les statistiques
$stats = $reservationModel->getStatistiquesMensuelles();

// CORRECTION : Vérification complète de toutes les clés du tableau
$statistiques = is_array($stats) ? $stats : [
    'total_reservations' => 0,
    'reservations_confirmees' => 0,
    'reservations_attente' => 0,
    'reservations_annulees' => 0,
    'revenus_totaux' => 0
];

// Récupérer les réservations récentes (avec gestion d'erreur)
$reservationsRecentes = [];
try {
    $reservationsData = $reservationModel->getReservationsAvecDetails();
    if (is_array($reservationsData)) {
        $reservationsRecentes = array_slice($reservationsData, 0, 5); // 5 plus récentes
    }
} catch (Exception $e) {
    // En cas d'erreur, on garde un tableau vide
    error_log("Erreur réservations récentes: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - BENIN LODGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
        .stat-card { transition: all 0.3s ease; border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 4px solid; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.2); }
        .border-left-primary { border-left-color: #1e3c72 !important; }
        .border-left-success { border-left-color: #1a7a4c !important; }
        .border-left-info { border-left-color: #117a8b !important; }
        .border-left-warning { border-left-color: #d39e00 !important; }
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
                        <li class="nav-item"><a class="nav-link text-white active" href="index.php"><i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="reservations.php"><i class="fas fa-list me-2"></i>Réservations</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="ajout-reservation.php"><i class="fas fa-plus-circle me-2"></i>Nouvelle Réservation</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="hotels.php"><i class="fas fa-building me-2"></i>Hôtels</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="chambres.php"><i class="fas fa-bed me-2"></i>Types de Chambres</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="statistiques.php"><i class="fas fa-chart-bar me-2"></i>Statistiques</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background-color: #f8f9fc;">
                <!-- En-tête -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #1e3c72;">
                        <i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="btn btn-sm btn-outline-secondary">
                            Aujourd'hui: <?php echo date('d/m/Y'); ?>
                        </span>
                    </div>
                </div>

                <!-- Cartes de Statistiques -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-primary h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #1e3c72;">
                                            Total Réservations
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $statistiques['total_reservations']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-check fa-2x" style="color: #1e3c72;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-success h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #1a7a4c;">
                                            Confirmées
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $statistiques['reservations_confirmees']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x" style="color: #1a7a4c;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-warning h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #d39e00;">
                                            En Attente
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo $statistiques['reservations_attente']; ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-clock fa-2x" style="color: #d39e00;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-info h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #117a8b;">
                                            Revenus (Mois)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php echo number_format((float)$statistiques['revenus_totaux'], 0, ',', ' '); ?> FCFA
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-money-bill-wave fa-2x" style="color: #117a8b;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Réservations Récentes -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-history me-2"></i>Réservations Récentes
                        </h6>
                        <a href="reservations.php" class="btn btn-sm btn-primary">Voir Tout</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Client</th>
                                        <th>Hôtel</th>
                                        <th>Dates</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($reservationsRecentes)): ?>
                                        <?php foreach ($reservationsRecentes as $reservation): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($reservation['nom_client'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($reservation['nom_hotel'] ?? 'N/A'); ?></td>
                                                <td>
                                                    <?php 
                                                    $dateArrivee = isset($reservation['date_arrivee']) ? date('d/m/Y', strtotime($reservation['date_arrivee'])) : 'N/A';
                                                    $dateDepart = isset($reservation['date_depart']) ? date('d/m/Y', strtotime($reservation['date_depart'])) : 'N/A';
                                                    echo $dateArrivee . ' - ' . $dateDepart;
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php echo isset($reservation['montant_total']) ? 
                                                        number_format((float)$reservation['montant_total'], 0, ',', ' ') . ' FCFA' : 
                                                        '0 FCFA'; ?>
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
                                                        <?php else: ?>
                                                            <span class="text-muted">N/A</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                <i class="fas fa-info-circle me-2"></i>Aucune réservation trouvée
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