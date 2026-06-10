<?php

class Gorev {
    private $conn;
    private $table = "gorev";
    public $id;
    public $baslik;
    public $aciklama;
    public $oncelik;
    public $durum;
    public $son_tarih;
    public $olusturan_id;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (baslik, aciklama, oncelik, durum, son_tarih, olusturan_id)
                  VALUES (:baslik, :aciklama, :oncelik, :durum, :son_tarih, :olusturan_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":baslik",       $this->baslik);
        $stmt->bindParam(":aciklama",     $this->aciklama);
        $stmt->bindParam(":oncelik",      $this->oncelik);
        $stmt->bindParam(":durum",        $this->durum);
        $stmt->bindParam(":son_tarih",    $this->son_tarih);
        $stmt->bindParam(":olusturan_id", $this->olusturan_id);
        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }

    public function read() {
        $query = "SELECT g.*,
                         u.ad AS olusturan_ad, u.soyad AS olusturan_soyad,
                         GROUP_CONCAT(CONCAT(c.ad, ' ', c.soyad) ORDER BY c.ad SEPARATOR ', ') AS atanan_calisanlar,
                         GROUP_CONCAT(c.id ORDER BY c.id SEPARATOR ',') AS atanan_calisan_ids
                  FROM " . $this->table . " g
                  LEFT JOIN users u       ON g.olusturan_id = u.id
                  LEFT JOIN gorev_atama ga ON g.id          = ga.gorev_id
                  LEFT JOIN calisan c     ON ga.calisan_id  = c.id
                  GROUP BY g.id
                  ORDER BY g.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT g.*,
                         u.ad AS olusturan_ad, u.soyad AS olusturan_soyad,
                         GROUP_CONCAT(CONCAT(c.ad, ' ', c.soyad) ORDER BY c.ad SEPARATOR ', ') AS atanan_calisanlar,
                         GROUP_CONCAT(c.id ORDER BY c.id SEPARATOR ',') AS atanan_calisan_ids
                  FROM " . $this->table . " g
                  LEFT JOIN users u       ON g.olusturan_id = u.id
                  LEFT JOIN gorev_atama ga ON g.id          = ga.gorev_id
                  LEFT JOIN calisan c     ON ga.calisan_id  = c.id
                  WHERE g.id = :id
                  GROUP BY g.id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update() {
        $query = "UPDATE " . $this->table . "
                  SET baslik = :baslik, aciklama = :aciklama, oncelik = :oncelik,
                      durum = :durum, son_tarih = :son_tarih
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":baslik",    $this->baslik);
        $stmt->bindParam(":aciklama",  $this->aciklama);
        $stmt->bindParam(":oncelik",   $this->oncelik);
        $stmt->bindParam(":durum",     $this->durum);
        $stmt->bindParam(":son_tarih", $this->son_tarih);
        $stmt->bindParam(":id",        $this->id);
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
