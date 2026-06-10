<?php
class GorevAtama {
    private $conn;
    private $table = "gorev_atama";
    public $id;
    public $gorev_id;
    public $calisan_id;

    public function __construct($db) {
        $this -> conn = $db;
    }
    public function create() {
        $query = "INSERT INTO " . $this -> table . " (gorev_id, calisan_id)
                  VALUES (:gorev_id, :calisan_id)";

        $stmt = $this -> conn -> prepare($query);

        $stmt -> bindParam(":gorev_id",  $this -> gorev_id);
        $stmt -> bindParam(":calisan_id", $this -> calisan_id);

        return $stmt->execute();
    }
    public function readByGorev() {
        $query = "SELECT ga.*, c.ad, c.soyad, c.unvan, d.ad AS departman_adi
                  FROM " . $this -> table . " ga
                  JOIN calisan c  ON ga.calisan_id = c.id
                  LEFT JOIN departman d ON c.departman_id = d.id
                  WHERE ga.gorev_id = :gorev_id";

        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":gorev_id", $this -> gorev_id);
        $stmt -> execute();
        return $stmt;
    }
    public function readByCalisan() {
        $query = "SELECT ga.*, g.baslik, g.oncelik, g.durum, g.son_tarih
                  FROM " . $this -> table . " ga
                  JOIN gorev g ON ga.gorev_id = g.id
                  WHERE ga.calisan_id = :calisan_id
                  ORDER BY g.son_tarih ASC";

        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":calisan_id", $this -> calisan_id);
        $stmt -> execute();
        return $stmt;
    }
    public function exists() {
        $query = "SELECT id FROM " . $this -> table . "
                  WHERE gorev_id = :gorev_id AND calisan_id = :calisan_id LIMIT 1";

        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":gorev_id",  $this -> gorev_id);
        $stmt -> bindParam(":calisan_id", $this -> calisan_id);
        $stmt -> execute();
        return $stmt -> rowCount() > 0;
    }
    public function delete() {
        $query = "DELETE FROM " . $this -> table . " WHERE id = :id";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":id", $this -> id);
        return $stmt -> execute();
    }
    public function deleteByGorev() {
        $query = "DELETE FROM " . $this -> table . " WHERE gorev_id = :gorev_id";
        $stmt = $this -> conn -> prepare($query);
        $stmt -> bindParam(":gorev_id", $this -> gorev_id);
        return $stmt -> execute();
    }
}
