<?php

class Calisan {
    private $conn;
    private $table = "calisan";
    public $id;
    public $ad;
    public $soyad;
    public $email;
    public $unvan;
    public $departman_id;
    public $created_at;

    public function __construct($db) {
        $this -> conn = $db;
    }
    public function create() {
        $query = "INSERT INTO " . $this -> table . " (ad, soyad, email, unvan, departman_id)
                  VALUES (:ad, :soyad, :email, :unvan, :departman_id)";

        $stmt = $this->conn->prepare($query);

        $stmt -> bindParam(":ad",          $this -> ad);
        $stmt -> bindParam(":soyad",       $this -> soyad);
        $stmt -> bindParam(":email",       $this -> email);
        $stmt -> bindParam(":unvan",       $this -> unvan);
        $stmt -> bindParam(":departman_id", $this -> departman_id);

        return $stmt->execute();
    }
    public function read() {
        $query = "SELECT c.*, d.ad AS departman_adi
                  FROM " . $this -> table . " c
                  LEFT JOIN departman d ON c.departman_id = d.id
                  ORDER BY c.ad ASC";

        $stmt = $this -> conn -> prepare($query);
        $stmt -> execute();
        return $stmt;
    }
    public function readOne() {
        $query = "SELECT c.*, d.ad AS departman_adi
                  FROM " . $this -> table . " c
                  LEFT JOIN departman d ON c.departman_id = d.id
                  WHERE c.id = :id LIMIT 1";

        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":id", $this -> id);
        $stmt -> execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function readByDepartment() {
        $query = "SELECT c.*, d.ad AS departman_adi
                  FROM " . $this -> table . " c
                  LEFT JOIN departman d ON c.departman_id = d.id
                  WHERE c.departman_id = :departman_id
                  ORDER BY c.ad ASC";

        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":departman_id", $this -> departman_id);
        $stmt -> execute();
        return $stmt;
    }
    public function update() {
        $query = "UPDATE " . $this -> table . "
                  SET ad = :ad, soyad = :soyad, email = :email,
                      unvan = :unvan, departman_id = :departman_id
                  WHERE id = :id";

        $stmt = $this -> conn -> prepare($query);

        $stmt -> bindParam(":ad",          $this -> ad);
        $stmt -> bindParam(":soyad",       $this -> soyad);
        $stmt -> bindParam(":email",       $this -> email);
        $stmt -> bindParam(":unvan",       $this -> unvan);
        $stmt -> bindParam(":departman_id", $this -> departman_id);
        $stmt -> bindParam(":id",          $this -> id);

        return $stmt->execute();
    }
    public function delete() {
        $query = "DELETE FROM " . $this -> table . " WHERE id = :id";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":id", $this -> id);
        return $stmt -> execute();
    }
}
