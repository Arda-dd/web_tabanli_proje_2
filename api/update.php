<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Oturum açmanız gerekiyor']);
    exit;
}

include_once '../config/database.php';
$db   = (new Database())->getConnection();
$type = $_POST['type'] ?? '';
$id   = $_POST['id']   ?? null;

if (empty($id)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID zorunludur']);
    exit;
}

switch ($type) {

    case 'calisan':
        include_once '../models/employee.php';
        $calisan              = new Calisan($db);
        $calisan->id          = $id;
        $calisan->ad          = trim($_POST['ad']    ?? '');
        $calisan->soyad       = trim($_POST['soyad'] ?? '');
        $calisan->email       = trim($_POST['email'] ?? '');
        $calisan->unvan       = trim($_POST['unvan'] ?? '');
        $calisan->departman_id = $_POST['departman_id'] ?? null;

        if (empty($calisan->ad) || empty($calisan->soyad)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Ad ve soyad zorunludur']);
            break;
        }

        if ($calisan->update()) {
            echo json_encode(['success' => true, 'message' => 'Çalışan güncellendi']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Güncellenemedi']);
        }
        break;

    case 'gorev':
        include_once '../models/task.php';
        include_once '../models/task_assignment.php';
        $gorev           = new Gorev($db);
        $gorev->id       = $id;
        $gorev->baslik   = trim($_POST['baslik']   ?? '');
        $gorev->aciklama = trim($_POST['aciklama'] ?? '');
        $gorev->oncelik  = $_POST['oncelik']   ?? 'orta';
        $gorev->durum    = $_POST['durum']     ?? 'beklemede';
        $gorev->son_tarih = $_POST['son_tarih'] ?? null;

        if (empty($gorev->baslik)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Görev başlığı zorunludur']);
            break;
        }

        if ($gorev->update()) {
            // Eski atamaları sil, yenileri ekle
            $atama = new GorevAtama($db);
            $atama->gorev_id = $id;
            $atama->deleteByGorev();

            $calisan_ids = $_POST['calisan_id'] ?? [];
            foreach ($calisan_ids as $cid) {
                $atama->calisan_id = intval($cid);
                $atama->create();
            }

            echo json_encode(['success' => true, 'message' => 'Görev güncellendi']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Güncellenemedi']);
        }
        break;

    case 'departman':
        include_once '../models/departments.php';
        $departman           = new Departman($db);
        $departman->id       = $id;
        $departman->ad       = trim($_POST['ad']       ?? '');
        $departman->aciklama = trim($_POST['aciklama'] ?? '');

        if (empty($departman->ad)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Departman adı zorunludur']);
            break;
        }

        if ($departman->update()) {
            echo json_encode(['success' => true, 'message' => 'Departman güncellendi']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Güncellenemedi']);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Geçersiz işlem türü']);
}
