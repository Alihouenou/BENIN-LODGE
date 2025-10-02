<?php
require_once 'config/init.php';
require_once 'models/Hotel.php';

$hotelModel = new Hotel();
$hotels = $hotelModel->getAvecStatistiques();

// Suppression d'un hôtel
if (isset($_GET['supprimer'])) {
    try {
        $hotelModel->delete($_GET['supprimer']);
        $_SESSION['success'] = "Hôtel supprimé avec succès!";
        header('Location: hotels.php');
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur lors de la suppression: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Hôtels - BENIN LODGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
        .hotel-card { transition: transform 0.3s ease; }
        .hotel-card:hover { transform: translateY(-5px); }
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
                        <li class="nav-item"><a class="nav-link text-white active" href="hotels.php"><i class="fas fa-building me-2"></i>Hôtels</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="chambres.php"><i class="fas fa-bed me-2"></i>Types de Chambres</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="statistiques.php"><i class="fas fa-chart-bar me-2"></i>Statistiques</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background-color: #f8f9fc;">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #1e3c72;"><i class="fas fa-building me-2"></i>Gestion des Hôtels</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="ajout-hotel.php" class="btn btn-success"><i class="fas fa-plus-circle me-1"></i>Nouvel Hôtel</a>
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
                    <?php foreach ($hotels as $hotel): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card shadow h-100 hotel-card">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="m-0 font-weight-bold"><?php echo htmlspecialchars($hotel['nom_hotel']); ?></h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <span class="badge bg-warning"><?php echo $hotel['etoiles']; ?> ⭐</span>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($hotel['ville']); ?></span>
                                    </div>
                                    
                                    <p class="card-text">
                                        <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                                        <?php echo htmlspecialchars($hotel['adresse'] ?? 'Adresse non renseignée'); ?>
                                    </p>
                                    
                                    <?php if (!empty($hotel['telephone'])): ?>
                                    <p class="card-text">
                                        <i class="fas fa-phone me-2 text-muted"></i>
                                        <?php echo htmlspecialchars($hotel['telephone']); ?>
                                    </p>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($hotel['email'])): ?>
                                    <p class="card-text">
                                        <i class="fas fa-envelope me-2 text-muted"></i>
                                        <?php echo htmlspecialchars($hotel['email']); ?>
                                    </p>
                                    <?php endif; ?>

                                    <!-- Statistiques -->
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <small class="text-muted">Réservations</small>
                                                <div class="h6 mb-0"><?php echo $hotel['total_reservations'] ?? 0; ?></div>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted">Occupation</small>
                                                <div class="h6 mb-0"><?php echo round($hotel['taux_occupation'] ?? 0, 1); ?>%</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <div class="btn-group w-100">
                                        <a href="modifier-hotel.php?id=<?php echo $hotel['id_hotel']; ?>" class="btn btn-outline-warning btn-sm">
                                            <i class="fas fa-edit"></i> Modifier
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-sm" 
                                                onclick="supprimerHotel(<?php echo $hotel['id_hotel']; ?>, '<?php echo htmlspecialchars($hotel['nom_hotel']); ?>')">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($hotels) == 0): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-building fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucun hôtel trouvé</h4>
                        <p class="text-muted">Commencez par ajouter votre premier hôtel.</p>
                        <a href="ajout-hotel.php" class="btn btn-primary">Ajouter un Hôtel</a>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function supprimerHotel(id, nom) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer l'hôtel "${nom}" ? Cette action est irréversible.`)) {
                window.location.href = `hotels.php?supprimer=${id}`;
            }
        }
    </script>
</body>
</html>