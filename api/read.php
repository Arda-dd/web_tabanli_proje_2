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
$type = $_GET['type'] ?? '';
$id   = $_GET['id']   ?? null;

switch ($type) {

    case 'calisan':
        include_once '../models/employee.php';
        $calisan = new Calisan($db);

        if ($id) {
            $calisan->id = $id;
            $row = $calisan->readOne();
            if ($row) {
                echo json_encode(['success' => true, 'data' => $row]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Çalışan bulunamadı']);
            }
        } else {
            $stmt = $calisan->read();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $data]);
        }
        break;

    case 'gorev':
        include_once '../models/task.php';
        $gorev = new Gorev($db);

        if ($id) {
            $gorev->id = $id;
            $row = $gorev->readOne();
            if ($row) {
                echo json_encode(['success' => true, 'data' => $row]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Görev bulunamadı']);
            }
        } else {
            $durum = $_GET['durum'] ?? null;
            if ($durum) {
                $gorev->durum = $durum;
                $stmt = $gorev->readByStatus();
            } else {
                $stmt = $gorev->read();
            }
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $data]);
        }
        break;

    case 'departman':
        include_once '../models/departments.php';
        $departman = new Departman($db);

        if ($id) {
            $departman->id = $id;
            $row = $departman->readOne();
            if ($row) {
                echo json_encode(['success' => true, 'data' => $row]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Departman bulunamadı']);
            }
        } else {
            $stmt = $departman->read();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $data]);
        }
        break;

    case 'gorev_atama':
        include_once '../models/task_assignment.php';
        $atama = new GorevAtama($db);

        $gorev_id   = $_GET['gorev_id']   ?? null;
        $calisan_id = $_GET['calisan_id'] ?? null;

        if ($gorev_id) {
            $atama->gorev_id = $gorev_id;
            $stmt = $atama->readByGorev();
        } elseif ($calisan_id) {
            $atama->calisan_id = $calisan_id;
            $stmt = $atama->readByCalisan();
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'gorev_id veya calisan_id gerekli']);
            break;
        }

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => $data]);
        break;

    default:
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Geçersiz işlem türü']);
}
