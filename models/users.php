<?php

class User {
    private $conn;
    private $table = "users";
    public $id;
    public $ad;
    public $soyad;
    public $email;
    public $password;
    public $created_at;

    public function __construct($db) {
        $this -> conn = $db;
    }
    public function create() {
        $query = "INSERT INTO " . $this -> table . " (ad, soyad, email, password)
                  VALUES (:ad, :soyad, :email, :password)";

        $stmt = $this -> conn -> prepare($query);

        $stmt -> bindParam(":ad",       $this -> ad);
        $stmt -> bindParam(":soyad",    $this -> soyad);
        $stmt -> bindParam(":email",    $this -> email);
        $stmt -> bindParam(":password", $this -> password);

        return $stmt->execute();
    }
    public function read() {
        $query = "SELECT id, ad, soyad, email, created_at FROM " . $this -> table . " ORDER BY created_at DESC";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> execute();
        return $stmt;
    }
    public function readOne() {
        $query = "SELECT id, ad, soyad, email, created_at FROM " . $this -> table . " WHERE id = :id LIMIT 1";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":id", $this -> id);
        $stmt -> execute();
        return $stmt -> fetch(PDO::FETCH_ASSOC);
    }
    public function findByEmail() {
        $query = "SELECT * FROM " . $this -> table . " WHERE email = :email LIMIT 1";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":email", $this -> email);
        $stmt -> execute();
        return $stmt -> fetch(PDO::FETCH_ASSOC);
    }
    public function emailExists() {
        $query = "SELECT id FROM " . $this -> table . " WHERE email = :email LIMIT 1";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":email", $this -> email);
        $stmt -> execute();
        return $stmt -> rowCount() > 0;
    }
    public function update() {
        $query = "UPDATE " . $this -> table . "
                  SET ad = :ad, soyad = :soyad, email = :email
                  WHERE id = :id";

        $stmt = $this -> conn -> prepare($query);

        $stmt -> bindParam(":ad",    $this -> ad);
        $stmt -> bindParam(":soyad", $this -> soyad);
        $stmt -> bindParam(":email", $this -> email);
        $stmt -> bindParam(":id",    $this -> id);

        return $stmt->execute();
    }
    public function updatePassword() {
        $query = "UPDATE " . $this -> table . " SET password = :password WHERE id = :id";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":password", $this -> password);
        $stmt -> bindParam(":id",       $this -> id);
        return $stmt->execute();
    }
    public function delete() {
        $query = "DELETE FROM " . $this -> table . " WHERE id = :id";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":id", $this -> id);
        return $stmt -> execute();
    }
}
