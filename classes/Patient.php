<?php
require_once 'Database.php';

class Patient {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // CREATE
    public function add($data) {
        $sql = "INSERT INTO patients 
                (nom, prenom, sexe, date_naissance, telephone, adresse, groupe_sanguin)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['sexe'],
            $data['date_naissance'],
            $data['telephone'],
            $data['adresse'],
            $data['groupe_sanguin']
        ]);
    }

    // READ
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM patients ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // DELETE
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM patients WHERE id = ?");
        return $stmt->execute([$id]);
    }
    // GET ONE PATIENT
public function getById($id) {
    $stmt = $this->db->prepare("SELECT * FROM patients WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// UPDATE
public function update($id, $data) {
    $sql = "UPDATE patients SET 
        nom = ?,
        prenom = ?,
        sexe = ?,
        date_naissance = ?,
        telephone = ?,
        adresse = ?,
        groupe_sanguin = ?
        WHERE id = ?";
        
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        $data['nom'],
        $data['prenom'],
        $data['sexe'],
        $data['date_naissance'],
        $data['telephone'],
        $data['adresse'],
        $data['groupe_sanguin'],
        $id 
    ]);
}

// SEARCH
public function search($keyword) {
    $stmt = $this->db->prepare(
        "SELECT * FROM patients 
         WHERE nom LIKE ? OR prenom LIKE ?"
    );
    $k = "%$keyword%";
    $stmt->execute([$k, $k]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}

