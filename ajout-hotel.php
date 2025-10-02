<?php
require_once 'config/init.php';
require_once 'models/Hotel.php';

$hotelModel = new Hotel();

// Traitement du formulaire d'ajout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupération et validation des données
        $nom_hotel = trim($_POST['nom_hotel'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $ville = trim($_POST['ville'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $etoiles = (int)($_POST['etoiles'] ?? 3);

        // Validation basique
        if (empty($nom_hotel) || empty($adresse) || empty($ville)) {
            throw new Exception("Tous les champs obligatoires doivent être remplis.");
        }

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("L'adresse email n'est pas valide.");
        }

        // Préparation des données pour l'insertion
        $data = [
            'nom_hotel' => $nom_hotel,
            'adresse' => $adresse,
            'ville' => $ville,
            'telephone' => $telephone,
            'email' => $email,
            'etoiles' => $etoiles
        ];

        // Insertion dans la base de données
        if ($hotelModel->create($data)) {
            $_SESSION['success'] = "Hôtel ajouté avec succès!";
            header('Location: hotels.php');
            exit();
        } else {
            throw new Exception("Erreur lors de l'ajout de l'hôtel.");
        }

    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Hôtel - BENIN LODGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { min-height: 100vh; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); }
        .required::after { content: " *"; color: red; }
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
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4" style="background-color: #f8f9fc; min-height: 100vh;">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #1e3c72;">
                        <i class="fas fa-plus-circle me-2"></i>Ajouter un Nouvel Hôtel
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <a href="hotels.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Retour à la liste
                        </a>
                    </div>
                </div>

                <!-- Messages d'alerte -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <div class="form-container">
                            <form method="POST" action="">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nom_hotel" class="form-label required">Nom de l'hôtel</label>
                                        <input type="text" class="form-control" id="nom_hotel" name="nom_hotel" 
                                               value="<?php echo htmlspecialchars($_POST['nom_hotel'] ?? ''); ?>" 
                                               required maxlength="100">
                                        <div class="form-text">Le nom officiel de l'établissement</div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="ville" class="form-label required">Ville</label>
                                        <input type="text" class="form-control" id="ville" name="ville" 
                                               value="<?php echo htmlspecialchars($_POST['ville'] ?? ''); ?>" 
                                               required maxlength="50">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="etoiles" class="form-label">Nombre d'étoiles</label>
                                        <select class="form-select" id="etoiles" name="etoiles">
                                            <option value="1" <?php echo ($_POST['etoiles'] ?? 3) == 1 ? 'selected' : ''; ?>>1 ⭐</option>
                                            <option value="2" <?php echo ($_POST['etoiles'] ?? 3) == 2 ? 'selected' : ''; ?>>2 ⭐⭐</option>
                                            <option value="3" <?php echo ($_POST['etoiles'] ?? 3) == 3 ? 'selected' : ''; ?>>3 ⭐⭐⭐</option>
                                            <option value="4" <?php echo ($_POST['etoiles'] ?? 3) == 4 ? 'selected' : ''; ?>>4 ⭐⭐⭐⭐</option>
                                            <option value="5" <?php echo ($_POST['etoiles'] ?? 3) == 5 ? 'selected' : ''; ?>>5 ⭐⭐⭐⭐⭐</option>
                                        </select>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label for="adresse" class="form-label required">Adresse complète</label>
                                        <textarea class="form-control" id="adresse" name="adresse" rows="2" 
                                                  required maxlength="255"><?php echo htmlspecialchars($_POST['adresse'] ?? ''); ?></textarea>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="telephone" class="form-label">Téléphone</label>
                                        <input type="tel" class="form-control" id="telephone" name="telephone" 
                                               value="<?php echo htmlspecialchars($_POST['telephone'] ?? ''); ?>" 
                                               maxlength="20">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                               maxlength="100">
                                    </div>
                                </div>

                                <div class="d-grid gap-2 d-md-flex justify-content-md-end border-top pt-4">
                                    <a href="hotels.php" class="btn btn-secondary me-md-2 px-4">
                                        <i class="fas fa-times me-1"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="fas fa-save me-1"></i>Enregistrer l'Hôtel
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validation côté client
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Veuillez remplir tous les champs obligatoires marqués d\'un astérisque (*).');
                }
            });
        });
    </script>
</body>
</html>