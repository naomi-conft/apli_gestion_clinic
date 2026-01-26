<?php
require_once 'Database.php';

class Medecin {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // AJOUT MÉDECIN + COMPTE USER
    public function add($data) {

        // 1️⃣ Création compte utilisateur
        $sqlUser = "INSERT INTO users (nom, email, password, role)
                    VALUES (?, ?, ?, 'medecin')";
        $stmtUser = $this->db->prepare($sqlUser);

        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);

        $stmtUser->execute([
            $data['nom'],
            $data['email'],
            $passwordHash
        ]);

        $userId = $this->db->lastInsertId();

        // 2️⃣ Création médecin
        $sqlMed = "INSERT INTO medecins (user_id, nom, prenom, specialite)
                   VALUES (?, ?, ?, ?)";
        $stmtMed = $this->db->prepare($sqlMed);

        return $stmtMed->execute([
            $userId,
            $data['nom'],
            $data['prenom'],
            $data['specialite']
        ]);
    }

    // LISTE
    public function getAll() {
        return $this->db->query("
            SELECT m.*, u.email
            FROM medecins m
            JOIN users u ON m.user_id = u.id
            ORDER BY m.id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET ONE
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT m.*, u.email
            FROM medecins m
            JOIN users u ON m.user_id = u.id
            WHERE m.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($id, $data) {

        // Update médecin
        $stmt = $this->db->prepare("
            UPDATE medecins
            SET nom = ?, prenom = ?, specialite = ?
            WHERE id = ?
        ");
        $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['specialite'],
            $id
        ]);

        // Update email user
        $stmtUser = $this->db->prepare("
            UPDATE users SET email = ?
            WHERE id = ?
        ");
        return $stmtUser->execute([
            $data['email'],
            $data['user_id']
        ]);
    }

    // DELETE
    public function delete($id) {

        // récupérer user_id
        $stmt = $this->db->prepare("SELECT user_id FROM medecins WHERE id = ?");
        $stmt->execute([$id]);
        $userId = $stmt->fetchColumn();

        // supprimer user (cascade médecin)
        $stmtDel = $this->db->prepare("DELETE FROM users WHERE id = ?");
        return $stmtDel->execute([$userId]);
    }

    public function getMedecinIdByUserId($userId)
    {
        $stmt = $this->db->prepare("
            SELECT id FROM medecins WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }
}