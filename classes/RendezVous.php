<?php
require_once __DIR__ . '/Database.php';

class RendezVous
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /* ============================
       LISTES POUR FORMULAIRES
    ============================ */

    public function getPatients()
    {
        return $this->db->query("
            SELECT id, nom, prenom 
            FROM patients 
            ORDER BY nom
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMedecins()
    {
        return $this->db->query("
            SELECT id, nom, prenom 
            FROM medecins 
            ORDER BY nom
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ============================
       CRUD RENDEZ-VOUS
    ============================ */

    public function add($patient_id, $medecin_id, $date_rdv)
    {
        $sql = "
            INSERT INTO rendez_vous (patient_id, medecin_id, date_rdv, status)
            VALUES (?, ?, ?, 'en_attente')
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$patient_id, $medecin_id, $date_rdv]);
    }

    public function getAll()
    {
        $sql = "
            SELECT r.*, 
                   p.nom AS patient_nom, p.prenom AS patient_prenom,
                   m.nom AS medecin_nom, m.prenom AS medecin_prenom
            FROM rendez_vous r
            JOIN patients p ON r.patient_id = p.id
            JOIN medecins m ON r.medecin_id = m.id
            ORDER BY r.date_rdv DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByMedecin($medecinId)
    {
        $stmt = $this->db->prepare("
            SELECT r.*, p.nom, p.prenom
            FROM rendez_vous r
            JOIN patients p ON r.patient_id = p.id
            WHERE r.medecin_id = ?
            ORDER BY r.date_rdv ASC
        ");
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTodayByMedecin($medecinId)
    {
        $stmt = $this->db->prepare("
            SELECT r.*, p.nom, p.prenom
            FROM rendez_vous r
            JOIN patients p ON r.patient_id = p.id
            WHERE r.medecin_id = ?
            AND DATE(r.date_rdv) = CURDATE()
            ORDER BY r.date_rdv ASC
        ");
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsDone($rdvId)
    {
        $stmt = $this->db->prepare("
            UPDATE rendez_vous 
            SET status = 'termine'
            WHERE id = ?
        ");
        return $stmt->execute([$rdvId]);
    }
}
