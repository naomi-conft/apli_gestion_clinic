<?php
require_once 'Database.php';

class Paiement
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function add($facture_id, $montant, $mode)
    {
        $sql = "INSERT INTO paiements (facture_id, montant_paye, mode_paiement, date_paiement)
                VALUES (?, ?, ?, CURDATE())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$facture_id, $montant, $mode]);

        $this->db->prepare("UPDATE factures SET statut='paye' WHERE id=?")
                 ->execute([$facture_id]);
    }

    public function getAll()
    {
        return $this->db->query("SELECT * FROM paiements")
                        ->fetchAll(PDO::FETCH_ASSOC);
    }
}
