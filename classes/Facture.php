<?php
require_once 'Database.php';

class Facture
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getConsultations()
    {
        $sql = "
            SELECT c.id, p.nom, p.prenom
            FROM consultations c
            JOIN rendez_vous r ON c.rendez_vous_id = r.id
            JOIN patients p ON r.patient_id = p.id
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($consultation_id, $montant)
    {
        $sql = "INSERT INTO factures (consultation_id, montant, statut, date_facture)
                VALUES (?, ?, 'non_paye', CURDATE())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$consultation_id, $montant]);
    }

    public function getAll()
    {
        $sql = "
            SELECT f.*, p.nom, p.prenom
            FROM factures f
            JOIN consultations c ON f.consultation_id = c.id
            JOIN rendez_vous r ON c.rendez_vous_id = r.id
            JOIN patients p ON r.patient_id = p.id
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
