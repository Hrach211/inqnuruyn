<?php
class Product {
    private $conn;
    private $table = "products";

    public function __construct($db) { $this->conn = $db; }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM " . $this->table . " ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($name, $price) {
        $sql = "INSERT INTO " . $this->table . " (name, price) VALUES (:n, :p)";
        return $this->conn->prepare($sql)->execute(['n' => $name, 'p' => $price]);
    }
}
?>