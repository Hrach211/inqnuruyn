<?php
class User {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function register($user, $pass) {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password) VALUES (:u, :p)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(['u' => $user, 'p' => $hashed]);
    }

    public function login($user, $pass) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $user_data = $stmt->fetch();
        if ($user_data && password_verify($pass, $user_data['password'])) {
            return $user_data;
        }
        return false;
    }
}