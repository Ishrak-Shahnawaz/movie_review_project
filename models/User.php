<?php
class User {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT id, username, email, phone, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function emailExists($email) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        return $stmt->num_rows > 0;
    }
    
    public function create($username, $email, $phone, $password) {
        $stmt = $this->db->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $phone, $password);
        return $stmt->execute();
    }
    
    public function update($user_id, $username, $phone, $password = null) {
        if ($password) {
            $stmt = $this->db->prepare("UPDATE users SET username = ?, phone = ?, password = ? WHERE id = ?");
            $stmt->bind_param("sssi", $username, $phone, $password, $user_id);
        } else {
            $stmt = $this->db->prepare("UPDATE users SET username = ?, phone = ? WHERE id = ?");
            $stmt->bind_param("ssi", $username, $phone, $user_id);
        }
        return $stmt->execute();
    }
    
    public function findById($user_id) {
        $stmt = $this->db->prepare("SELECT username, email, phone, password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>