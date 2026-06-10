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

switch ($type) {

    case 'calisan':
        include_once '../models/employee.php';
        $calisan              = new Calisan($db);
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

        if ($calisan->create()) {
            echo json_encode(['success' => true, 'message' => 'Çalışan başarıyla eklendi']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Çalışan eklenemedi']);
        }
        break;

    case 'gorev':
        include_once '../models/task.php';
        include_once '../models/task_assignment.php';
        $gorev               = new Gorev($db);
        $gorev->baslik       = trim($_POST['baslik']   ?? '');
        $gorev->aciklama     = trim($_POST['aciklama'] ?? '');
        $gorev->oncelik      = $_POST['oncelik']   ?? 'orta';
        $gorev->durum        = $_POST['durum']     ?? 'beklemede';
        $gorev->son_tarih    = $_POST['son_tarih'] ?? null;
        $gorev->olusturan_id = $_SESSION['user_id'];

        if (empty($gorev->baslik)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Görev başlığı zorunludur']);
            break;
        }

        if ($gorev->create()) {
            $calisan_ids = $_POST['calisan_id'] ?? [];
            if (!empty($calisan_ids)) {
                $atama = new GorevAtama($db);
                $atama->gorev_id = $gorev->id;
                foreach ($calisan_ids as $cid) {
                    $atama->calisan_id = intval($cid);
                    if (!$atama->exists()) {
                        $atama->create();
                    }
                }
            }
            echo json_encode(['success' => true, 'message' => 'Görev oluşturuldu ve atandı']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Görev oluşturulamadı']);
        }
        break;

    case 'departman':
        include_once '../models/departments.php';
        $departman           = new Departman($db);
        $departman->ad       = trim($_POST['ad']       ?? '');
        $departman->aciklama = trim($_POST['aciklama'] ?? '');

        if (empty($departman->ad)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Departman adı zorunludur']);
            break;
        }

        if ($departman->create()) {
            echo json_encode(['success' => true, 'message' => 'Departman başarıyla eklendi']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Departman eklenemedi']);
        }
        break;

    case 'gorev_atama':
        include_once '../models/task_assignment.php';
        $atama             = new GorevAtama($db);
        $atama->gorev_id   = $_POST['gorev_id']   ?? null;
        $atama->calisan_id = $_POST['calisan_id'] ?? null;

        if (empty($atama->gorev_id) || empty($atama->calisan_id)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Görev ve çalışan seçimi zorunludur']);
            break;
        }

        if ($atama->exists()) {
            echo json_encode(['success' => false, 'message' => 'Bu çalışan göreve zaten atanmış']);
            break;
        }

        if ($atama->create()) {
            echo json_encode(['success' => true, 'message' => 'Görev başarıyla atandı']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Atama yapılamadı']);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Geçersiz işlem türü']);
}
