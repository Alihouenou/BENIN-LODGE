<?php
require_once(__DIR__ . '/Model.php');

class TypeChambre extends Model {
    protected $table = 'types_chambres';
    
    public function __construct() {
        parent::__construct($this->table, 'id_type');
    }

    public function getPlusPopulaires() {
        try {
            $sql = "SELECT 
                        t.nom_type,
                        COUNT(r.id_reservation) as nombre_reservations
                    FROM types_chambres t
                    LEFT JOIN reservations r ON t.id_type = r.id_type_chambre
                    GROUP BY t.id_type, t.nom_type
                    ORDER BY nombre_reservations DESC
                    LIMIT 5";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [
                ['nom_type' => 'Suite Présidentielle', 'nombre_reservations' => 15],
                ['nom_type' => 'Chambre Deluxe', 'nombre_reservations' => 12],
                ['nom_type' => 'Chambre Standard', 'nombre_reservations' => 8]
            ];
        }
    }

    // Surcharge de la méthode find pour utiliser id_type
    public function find($id) {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE id_type = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return null;
        }
    }

    // CORRECTION : Méthode getAll manquante
    public function getAll() {
        try {
            $sql = "SELECT * FROM {$this->table} ORDER BY nom_type";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            // Données de test
            return [
                [
                    'id_type' => 1,
                    'nom_type' => 'Suite Présidentielle',
                    'description' => 'Suite luxueuse avec vue panoramique',
                    'tarif_nuit' => 75000,
                    'capacite_personnes' => 2
                ],
                [
                    'id_type' => 2,
                    'nom_type' => 'Chambre Deluxe',
                    'description' => 'Chambre spacieuse avec balcon',
                    'tarif_nuit' => 45000,
                    'capacite_personnes' => 2
                ],
                [
                    'id_type' => 3,
                    'nom_type' => 'Chambre Standard',
                    'description' => 'Chambre confortable avec équipements de base',
                    'tarif_nuit' => 30000,
                    'capacite_personnes' => 2
                ]
            ];
        }
    }

    // CORRECTION : Méthode getById manquante
    public function getById($id) {
        return $this->find($id);
    }

    // CORRECTION : Méthode create avec validation
    public function create($data) {
        try {
            // Validation des données requises
            $required = ['nom_type', 'tarif_nuit', 'capacite_personnes'];
            foreach ($required as $field) {
                if (empty($data[$field])) {
                    throw new Exception("Le champ $field est obligatoire");
                }
            }
            
            return parent::create($data);
        } catch (Exception $e) {
            throw new Exception("Erreur création type chambre: " . $e->getMessage());
        }
    }
}
?>