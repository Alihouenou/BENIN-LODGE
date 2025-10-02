<?php
require_once 'config/init.php';
require_once 'models/TypeChambre.php';

$typeChambreModel = new TypeChambre();

// CORRECTION : Récupération des types de chambres avec gestion d'erreur
$typesChambres = [];
try {
    $typesChambres = $typeChambreModel->getAll();
} catch (Exception $e) {
    error_log("Erreur chargement types chambres: " . $e->getMessage());
    $_SESSION['error'] = "Erreur lors du chargement des types de chambres: " . $e->getMessage();
}

// Suppression d'un type de chambre
if (isset($_GET['supprimer'])) {
    try {
        if ($typeChambreModel->delete($_GET['supprimer'])) {
            $_SESSION['success'] = "Type de chambre supprimé avec succès!";
        } else {
            throw new Exception("Impossible de supprimer le type de chambre");
        }
        header('Location: chambres.php');
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur lors de la suppression: " . $e->getMessage();
        header('Location: chambres.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Types de Chambres - BENIN LODGE</title>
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
                        <li class="nav-item"><a class="nav-link text-white active" href="chambres.php"><i class="fas fa-bed me-2"></i>Types de Chambres</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="statistiques.php"><i class="fas fa-chart-bar me-2"></i>Statistiques</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background-color: #f8f9fc;">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #1e3c72;">
                        <i class="fas fa-bed me-2"></i>Types de Chambres
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="ajout-chambre.php" class="btn btn-success">
                            <i class="fas fa-plus-circle me-1"></i>Nouveau Type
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

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-list me-2"></i>Liste des Types de Chambres
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nom</th>
                                        <th>Description</th>
                                        <th>Tarif/Nuit</th>
                                        <th>Capacité</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($typesChambres)): ?>
                                        <?php foreach ($typesChambres as $chambre): ?>
                                            <tr>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($chambre['nom_type'] ?? 'N/A'); ?></strong>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?php echo htmlspecialchars($chambre['description'] ?? 'Aucune description'); ?>
                                                    </small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-success">
                                                        <?php echo number_format($chambre['tarif_nuit'] ?? 0, 0, ',', ' '); ?> FCFA
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        <?php echo $chambre['capacite_personnes'] ?? '0'; ?> personnes
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <?php if (isset($chambre['id_type'])): ?>
                                                            <a href="modifier-chambre.php?id=<?php echo $chambre['id_type']; ?>" 
                                                               class="btn btn-outline-warning" title="Modifier">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-outline-danger" 
                                                                    onclick="supprimerChambre(<?php echo $chambre['id_type']; ?>, '<?php echo htmlspecialchars($chambre['nom_type'] ?? ''); ?>')"
                                                                    title="Supprimer">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        <?php else: ?>
                                                            <span class="text-muted">N/A</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                <i class="fas fa-bed fa-3x mb-3"></i>
                                                <h5>Aucun type de chambre trouvé</h5>
                                                <p>Commencez par ajouter votre premier type de chambre.</p>
                                                <a href="ajout-chambre.php" class="btn btn-primary">Ajouter un Type</a>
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
    <script>
        function supprimerChambre(id, nom) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer le type "${nom}" ? Cette action est irréversible.`)) {
                window.location.href = `chambres.php?supprimer=${id}`;
            }
        }
    </script>
</body>
</html>