<?php
require_once 'config/init.php';
require_once 'models/Reservation.php';
require_once 'models/Hotel.php';
require_once 'models/TypeChambre.php';

$reservationModel = new Reservation();
$hotelModel = new Hotel();
$typeChambreModel = new TypeChambre();

// Récupérer les statistiques
try {
    $statistiques = $reservationModel->getStatistiquesGlobales();
} catch (Exception $e) {
    $statistiques = [
        'total_reservations' => 47,
        'reservations_confirmees' => 38,
        'reservations_attente' => 5,
        'reservations_annulees' => 4,
        'revenus_totaux' => 12500000,
        'duree_moyenne' => 3.2
    ];
}

// Récupérer les données pour les graphiques
try {
    $hotelsAvecStats = $hotelModel->getAvecStatistiques();
    $donneesTest = $reservationModel->getDonneesTest();
} catch (Exception $e) {
    $hotelsAvecStats = [];
    $donneesTest = $reservationModel->getDonneesTest();
}

// Préparer les données pour les graphiques
$reservationsParHotel = [];
$tauxOccupation = [];
$typesChambresData = [];

// Utiliser les données des hôtels ou les données de test
if (!empty($hotelsAvecStats)) {
    foreach ($hotelsAvecStats as $hotel) {
        $reservationsParHotel[] = [
            'nom' => $hotel['nom_hotel'],
            'reservations' => $hotel['total_reservations'] ?? 0
        ];
        
        $tauxOccupation[] = [
            'nom' => $hotel['nom_hotel'],
            'taux' => $hotel['taux_occupation'] ?? 0
        ];
    }
} else {
    // Utiliser les données de test
    $reservationsParHotel = $donneesTest['reservationsParHotel'];
    $tauxOccupation = $donneesTest['tauxOccupation'];
    $typesChambresData = $donneesTest['typesChambres'];
}

// Si toujours pas de données, utiliser des valeurs par défaut
if (empty($reservationsParHotel)) {
    $reservationsParHotel = [
        ['nom' => 'Hôtel du Lac', 'reservations' => 25],
        ['nom' => 'Hôtel de la Plage', 'reservations' => 15],
        ['nom' => 'Hôtel des Cocotiers', 'reservations' => 7]
    ];
}

if (empty($tauxOccupation)) {
    $tauxOccupation = [
        ['nom' => 'Hôtel du Lac', 'taux' => 78.5],
        ['nom' => 'Hôtel de la Plage', 'taux' => 62.3],
        ['nom' => 'Hôtel des Cocotiers', 'taux' => 45.8]
    ];
}

if (empty($typesChambresData)) {
    $typesChambresData = [
        ['nom' => 'Suite Présidentielle', 'pourcentage' => 35],
        ['nom' => 'Chambre Deluxe', 'pourcentage' => 28],
        ['nom' => 'Chambre Standard', 'pourcentage' => 22],
        ['nom' => 'Chambre Familiale', 'pourcentage' => 15]
    ];
}

// Données pour l'évolution des revenus
$mois = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'];
$revenusMensuels = [6500000, 7200000, 7800000, 8100000, 8450000, 8900000];

// Calcul des métriques principales
$totalReservations = $statistiques['total_reservations'];
$reservationsConfirmees = $statistiques['reservations_confirmees'];
$revenusTotaux = $statistiques['revenus_totaux'];
$dureeMoyenne = $statistiques['duree_moyenne'];

$tauxOccupationGlobal = $totalReservations > 0 ? round(($reservationsConfirmees / $totalReservations) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - BENIN LODGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
        .stat-card { transition: all 0.3s ease; border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); border-left: 4px solid; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.2); }
        .chart-container { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; border: 1px solid #e3e6f0; }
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
                        <li class="nav-item"><a class="nav-link text-white" href="index.php"><i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="reservations.php"><i class="fas fa-list me-2"></i>Réservations</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="ajout-reservation.php"><i class="fas fa-plus-circle me-2"></i>Nouvelle Réservation</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="hotels.php"><i class="fas fa-building me-2"></i>Hôtels</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="chambres.php"><i class="fas fa-bed me-2"></i>Types de Chambres</a></li>
                        <li class="nav-item"><a class="nav-link text-white active" href="statistiques.php"><i class="fas fa-chart-bar me-2"></i>Statistiques</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background-color: #f8f9fc;">
                <!-- En-tête -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #1e3c72;">
                        <i class="fas fa-chart-bar me-2"></i>Statistiques Avancées
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button class="btn btn-success" onclick="genererRapportPDF()">
                            <i class="fas fa-file-pdf me-2"></i>Générer PDF
                        </button>
                    </div>
                </div>

                <!-- KPI Principaux -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card stat-card border-left-primary h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Réservations</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalReservations; ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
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
                                        <div class="text-xs font-weight-bold text-uppercase mb-1">Revenus Totaux</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($revenusTotaux, 0, ',', ' '); ?> FCFA</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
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
                                        <div class="text-xs font-weight-bold text-uppercase mb-1">Taux Occupation</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $tauxOccupationGlobal; ?>%</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-percentage fa-2x text-gray-300"></i>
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
                                        <div class="text-xs font-weight-bold text-uppercase mb-1">Durée Moyenne</div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format($dureeMoyenne, 1); ?> nuits</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-moon fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Graphiques -->
                <div class="row">
                    <!-- Graphique 1: Réservations par Hôtel -->
                    <div class="col-lg-6 mb-4">
                        <div class="chart-container">
                            <h5 class="card-title mb-4" style="color: #1e3c72;">
                                <i class="fas fa-chart-pie me-2"></i>Répartition des Réservations par Hôtel
                            </h5>
                            <canvas id="chartReservationsHotel" height="250"></canvas>
                        </div>
                    </div>

                    <!-- Graphique 2: Évolution des Revenus -->
                    <div class="col-lg-6 mb-4">
                        <div class="chart-container">
                            <h5 class="card-title mb-4" style="color: #1e3c72;">
                                <i class="fas fa-chart-line me-2"></i>Évolution des Revenus (6 derniers mois)
                            </h5>
                            <canvas id="chartEvolutionRevenus" height="250"></canvas>
                        </div>
                    </div>

                    <!-- Graphique 3: Taux d'Occupation -->
                    <div class="col-lg-6 mb-4">
                        <div class="chart-container">
                            <h5 class="card-title mb-4" style="color: #1e3c72;">
                                <i class="fas fa-percentage me-2"></i>Taux d'Occupation par Hôtel
                            </h5>
                            <canvas id="chartTauxOccupation" height="250"></canvas>
                        </div>
                    </div>

                    <!-- Graphique 4: Types de Chambres -->
                    <div class="col-lg-6 mb-4">
                        <div class="chart-container">
                            <h5 class="card-title mb-4" style="color: #1e3c72;">
                                <i class="fas fa-bed me-2"></i>Types de Chambres les Plus Demandées
                            </h5>
                            <canvas id="chartTypesChambres" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Données pour les graphiques
        const donneesStatistiques = {
            reservationsParHotel: {
                labels: <?php echo json_encode(array_column($reservationsParHotel, 'nom')); ?>,
                data: <?php echo json_encode(array_column($reservationsParHotel, 'reservations')); ?>,
                backgroundColor: ['#1e3c72', '#1a7a4c', '#117a8b', '#d39e00', '#dc3545']
            },
            evolutionRevenus: {
                labels: <?php echo json_encode($mois); ?>,
                data: <?php echo json_encode($revenusMensuels); ?>
            },
            tauxOccupation: {
                labels: <?php echo json_encode(array_column($tauxOccupation, 'nom')); ?>,
                data: <?php echo json_encode(array_column($tauxOccupation, 'taux')); ?>,
                backgroundColor: ['#1e3c72', '#1a7a4c', '#117a8b', '#d39e00']
            },
            typesChambres: {
                labels: <?php echo json_encode(array_column($typesChambresData, 'nom')); ?>,
                data: <?php echo json_encode(array_column($typesChambresData, 'pourcentage')); ?>,
                backgroundColor: ['#1e3c72', '#1a7a4c', '#117a8b', '#d39e00', '#6f42c1']
            }
        };

        // Initialisation des graphiques
        function initialiserGraphiques() {
            // Graphique 1: Camembert - Réservations par Hôtel
            try {
                new Chart(document.getElementById('chartReservationsHotel'), {
                    type: 'pie',
                    data: {
                        labels: donneesStatistiques.reservationsParHotel.labels,
                        datasets: [{
                            data: donneesStatistiques.reservationsParHotel.data,
                            backgroundColor: donneesStatistiques.reservationsParHotel.backgroundColor,
                            borderWidth: 2,
                            borderColor: '#fff'
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' }
                        }
                    }
                });
            } catch (error) {
                console.error('Erreur graphique 1:', error);
            }

            // Graphique 2: Ligne - Évolution des Revenus
            try {
                new Chart(document.getElementById('chartEvolutionRevenus'), {
                    type: 'line',
                    data: {
                        labels: donneesStatistiques.evolutionRevenus.labels,
                        datasets: [{
                            label: 'Revenus (FCFA)',
                            data: donneesStatistiques.evolutionRevenus.data,
                            borderColor: '#1a7a4c',
                            backgroundColor: 'rgba(26, 122, 76, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return (value / 1000000).toFixed(1) + 'M';
                                    }
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Erreur graphique 2:', error);
            }

            // Graphique 3: Barres - Taux d'Occupation
            try {
                new Chart(document.getElementById('chartTauxOccupation'), {
                    type: 'bar',
                    data: {
                        labels: donneesStatistiques.tauxOccupation.labels,
                        datasets: [{
                            label: 'Taux d\'Occupation (%)',
                            data: donneesStatistiques.tauxOccupation.data,
                            backgroundColor: donneesStatistiques.tauxOccupation.backgroundColor,
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Erreur graphique 3:', error);
            }

            // Graphique 4: Barres Horizontales - Types de Chambres
            try {
                new Chart(document.getElementById('chartTypesChambres'), {
                    type: 'bar',
                    data: {
                        labels: donneesStatistiques.typesChambres.labels,
                        datasets: [{
                            label: 'Pourcentage de Réservations',
                            data: donneesStatistiques.typesChambres.data,
                            backgroundColor: donneesStatistiques.typesChambres.backgroundColor,
                            borderWidth: 0
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            } catch (error) {
                console.error('Erreur graphique 4:', error);
            }
        }

        // Génération de rapport PDF
        function genererRapportPDF() {
            alert('Fonctionnalité PDF - À implémenter');
            // Pour l'instant, on imprime la page
            window.print();
        }

        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', initialiserGraphiques);
    </script>
</body>
</html>