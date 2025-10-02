<?php
require_once 'config/init.php';
require_once 'models/TypeChambre.php';

$typeChambreModel = new TypeChambre();

// Récupérer le type à modifier
$typeChambre = null;
if (isset($_GET['id'])) {
    $typeChambre = $typeChambreModel->getById($_GET['id']);
}

if (!$typeChambre) {
    $_SESSION['error'] = "Type de chambre non trouvé!";
    header('Location: chambres.php');
    exit();
}

// Traitement du formulaire
if ($_POST) {
    try {
        $data = [
            'nom_type' => $_POST['nom_type'],
            'description' => $_POST['description'],
            'tarif_nuit' => $_POST['tarif_nuit'],
            'capacite_personnes' => $_POST['capacite_personnes']
        ];

        $typeChambreModel->update($_GET['id'], $data);
        $_SESSION['success'] = "Type de chambre modifié avec succès!";
        header('Location: chambres.php');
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
    <title>Modifier Type de Chambre - BENIN LODGE</title>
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

            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background-color: #f8f9fc;">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #1e3c72;"><i class="fas fa-edit me-2"></i>Modifier Type de Chambre</h1>
                    <a href="chambres.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Retour</a>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                <?php endif; ?>

                <div class="card shadow">
                    <div class="card-header bg-warning text-white">
                        <h6 class="m-0 font-weight-bold"><i class="fas fa-edit me-2"></i>Modification <?php echo htmlspecialchars($typeChambre['nom_type']); ?></h6>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nom du type *</label>
                                    <input type="text" class="form-control" name="nom_type" value="<?php echo htmlspecialchars($typeChambre['nom_type']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tarif par nuit (FCFA) *</label>
                                    <input type="number" class="form-control" name="tarif_nuit" value="<?php echo $typeChambre['tarif_nuit']; ?>" min="0" step="1000" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Capacité (personnes) *</label>
                                    <select class="form-select" name="capacite_personnes" required>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo $typeChambre['capacite_personnes'] == $i ? 'selected' : ''; ?>>
                                                <?php echo $i; ?> personne<?php echo $i > 1 ? 's' : ''; ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($typeChambre['description'] ?? ''); ?></textarea>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Enregistrer</button>
                                <a href="chambres.php" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>