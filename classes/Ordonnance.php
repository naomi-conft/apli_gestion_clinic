<?php
require_once __DIR__ . '/Database.php';

class Ordonnance
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /* =========================
       Vérifier existence ordonnance
    ========================= */
    public function existsForConsultation($consultationId)
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM ordonnances WHERE consultation_id = ?
        ");
        $stmt->execute([$consultationId]);
        return $stmt->fetchColumn() > 0;
    }

    /* =========================
       Consultations du médecin connecté
    ========================= */
    public function getConsultationsByMedecin($medecinId)
    {
        $stmt = $this->db->prepare("
            SELECT c.id, p.nom, p.prenom, c.date_consultation
            FROM consultations c
            JOIN rendez_vous r ON c.rendez_vous_id = r.id
            JOIN patients p ON r.patient_id = p.id
            WHERE r.medecin_id = ?
            AND c.id NOT IN (SELECT consultation_id FROM ordonnances)
            ORDER BY c.date_consultation DESC
        ");
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* =========================
       AJOUT ORDONNANCE
    ========================= */
    public function add($data)
    {
        if ($this->existsForConsultation($data['consultation_id'])) {
            return false;
        }

        $stmt = $this->db->prepare("
            INSERT INTO ordonnances (consultation_id, medicaments, recommandations)
            VALUES (?, ?, ?)
        ");

        return $stmt->execute([
            $data['consultation_id'],
            $data['medicaments'],
            $data['recommandations']
        ]);
    }

    /* =========================
       LISTE ORDONNANCES PAR MÉDECIN
    ========================= */
    public function getAllByMedecin($medecinId)
    {
        $stmt = $this->db->prepare("
            SELECT o.*, p.nom, p.prenom
            FROM ordonnances o
            JOIN consultations c ON o.consultation_id = c.id
            JOIN rendez_vous r ON c.rendez_vous_id = r.id
            JOIN patients p ON r.patient_id = p.id
            WHERE r.medecin_id = ?
            ORDER BY o.id DESC
        ");
        $stmt->execute([$medecinId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
