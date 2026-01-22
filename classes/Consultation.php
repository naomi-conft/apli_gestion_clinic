<?php
require_once __DIR__ . '/Database.php';

class Consultation {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /* ============================
       VERIFIER SI CONSULTATION EXISTE
    ============================ */
    public function existsForRdv($rendezVousId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM consultations WHERE rendez_vous_id = ?
        ");
        $stmt->execute([$rendezVousId]);
        return $stmt->fetchColumn() > 0;
    }

    /* ============================
       CREATE CONSULTATION
    ============================ */
    public function add($data)
    {
        // sécurité : pas de double consultation
        if ($this->existsForRdv($data['rendez_vous_id'])) {
            return false;
        }

        $stmt = $this->db->prepare("
            INSERT INTO consultations 
            (rendez_vous_id, symptomes, diagnostic, traitement, date_consultation)
            VALUES (?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $data['rendez_vous_id'],
            $data['symptomes'],
            $data['diagnostic'],
            $data['traitement']
        ]);

        // marquer le RDV comme terminé
        $this->terminerRendezVous($data['rendez_vous_id']);

        return true;
    }

    /* ============================
       READ
    ============================ */
    public function getByMedecin($medecinId)
    {
        $stmt = $this->db->prepare("
            SELECT c.*, p.nom, p.prenom
            FROM consultations c
            JOIN rendez_vous r ON c.rendez_vous_id = r.id
            JOIN patients p ON r.patient_id = p.id
            WHERE r.medecin_id = ?
            ORDER BY c.date_consultation DESC
        ");
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM consultations WHERE id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ============================
       TERMINER RDV
    ============================ */
    private function terminerRendezVous($rendez_vous_id)
    {
        $stmt = $this->db->prepare("
            UPDATE rendez_vous SET status = 'termine' WHERE id = ?
        ");
        $stmt->execute([$rendez_vous_id]);
    }
}
