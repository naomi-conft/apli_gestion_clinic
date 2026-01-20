<?php
require_once 'Database.php';

class RendezVous
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getPatients()
    {
        return $this->db->query("SELECT id, nom, prenom FROM patients")
                        ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMedecins()
    {
        return $this->db->query("SELECT id, nom, prenom FROM medecins")
                        ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($patient_id, $medecin_id, $date_rdv)
    {
        $sql = "INSERT INTO rendez_vous (patient_id, medecin_id, date_rdv)
                VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$patient_id, $medecin_id, $date_rdv]);
    }

    public function getAll()
    {
        $sql = "
            SELECT r.*, p.nom AS patient_nom, p.prenom AS patient_prenom,
                   m.nom AS medecin_nom, m.prenom AS medecin_prenom
            FROM rendez_vous r
            JOIN patients p ON r.patient_id = p.id
            JOIN medecins m ON r.medecin_id = m.id
            ORDER BY r.date_rdv DESC
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
