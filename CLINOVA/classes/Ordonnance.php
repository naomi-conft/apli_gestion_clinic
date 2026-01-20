<?php
require_once 'Database.php';

class Ordonnance
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getConsultations()
    {
        $sql = "
            SELECT c.id, p.nom, p.prenom, c.date_consultation
            FROM consultations c
            JOIN rendez_vous r ON c.rendez_vous_id = r.id
            JOIN patients p ON r.patient_id = p.id
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($consultation_id, $medicaments, $recommandations)
    {
        $sql = "INSERT INTO ordonnance (id_consultation, medicaments, recommandations)
                VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$consultation_id, $medicaments, $recommandations]);
    }

    public function getAll()
    {
        $sql = "
            SELECT o.*, p.nom, p.prenom
            FROM ordonnance o
            JOIN consultations c ON o.id_consultation = c.id
            JOIN rendez_vous r ON c.rendez_vous_id = r.id
            JOIN patients p ON r.patient_id = p.id
        ";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
