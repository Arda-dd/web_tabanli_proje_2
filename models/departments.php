<?php

class Departman {
    private $conn;
    private $table = "departman";
    public $id;
    public $ad;
    public $aciklama;
    public function __construct($db) {
        $this -> conn = $db;
    }
    public function create() { //create
        $query = "INSERT INTO " . $this -> table . " (ad, aciklama)
                  VALUES (:ad, :aciklama)";
        $stmt = $this -> conn -> prepare($query);
        $stmt->bindParam(":ad",       $this -> ad);
        $stmt->bindParam(":aciklama", $this -> aciklama);

        return $stmt -> execute();
    }
    public function read() {
        $query = "SELECT * FROM " . $this -> table . " ORDER BY ad ASC";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> execute();
        return $stmt;
    }
    public function readOne() {
        $query = "SELECT * FROM " . $this -> table . " WHERE id = :id LIMIT 1";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":id", $this->id);
        $stmt -> execute();
        return $stmt -> fetch(PDO::FETCH_ASSOC);
    }
    public function update() { //update
        $query = "UPDATE " . $this -> table . "
                  SET ad = :ad, aciklama = :aciklama
                  WHERE id = :id";

        $stmt = $this -> conn -> prepare($query);

        $stmt -> bindParam(":ad",       $this -> ad);
        $stmt -> bindParam(":aciklama", $this -> aciklama);
        $stmt -> bindParam(":id",       $this -> id);

        return $stmt->execute();
    }
    public function delete() { //delete
        $query = "DELETE FROM " . $this -> table . " WHERE id = :id";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
