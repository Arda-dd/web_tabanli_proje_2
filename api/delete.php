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
        $calisan     = new Calisan($db);
        $calisan->id = $id;

        if ($calisan->delete()) {
            echo json_encode(['success' => true, 'message' => 'Çalışan silindi']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Silinemedi']);
        }
        break;

    case 'gorev':
        include_once '../models/task.php';
        include_once '../models/task_assignment.php';
        $gorev     = new Gorev($db);
        $gorev->id = $id;

        // Göreve ait atamaları önce sil (CASCADE zaten yapıyor ama açık olsun)
        $atama           = new GorevAtama($db);
        $atama->gorev_id = $id;
        $atama->deleteByGorev();

        if ($gorev->delete()) {
            echo json_encode(['success' => true, 'message' => 'Görev silindi']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Silinemedi']);
        }
        break;

    case 'departman':
        include_once '../models/departments.php';
        $departman     = new Departman($db);
        $departman->id = $id;

        if ($departman->delete()) {
            echo json_encode(['success' => true, 'message' => 'Departman silindi']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Silinemedi']);
        }
        break;

    case 'gorev_atama':
        include_once '../models/task_assignment.php';
        $atama     = new GorevAtama($db);
        $atama->id = $id;

        if ($atama->delete()) {
            echo json_encode(['success' => true, 'message' => 'Atama kaldırıldı']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Silinemedi']);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Geçersiz işlem türü']);
}
