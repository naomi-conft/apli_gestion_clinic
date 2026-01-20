<?php
require_once 'Database.php';

class Consultation {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // CREATE
    public function add($data) {
        $sql = "INSERT INTO consultations 
            (rendez_vous_id, symptomes, diagnostic, traitement, date_consultation)
            VALUES (?, ?, ?, ?, NOW())";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['rendez_vous_id'],
            $data['symptomes'],
            $data['diagnostic'],
            $data['traitement']
        ]);
    }

    // READ
    public function getAll() {
        $sql = "SELECT c.*, 
                       p.nom AS patient_nom, p.prenom AS patient_prenom,
                       m.nom AS medecin_nom, m.prenom AS medecin_prenom
                FROM consultations c
                JOIN rendez_vous r ON c.rendez_vous_id = r.id
                JOIN patients p ON r.patient_id = p.id
                JOIN medecins m ON r.medecin_id = m.id
                ORDER BY c.id DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM consultations WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
