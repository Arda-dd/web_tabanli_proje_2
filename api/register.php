<?php
header('Content-Type: application/json');

include_once '../config/database.php';
include_once '../models/users.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

// Get posted data
$ad = trim($_POST['ad'] ?? '');
$soyad = trim($_POST['soyad'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Basic validation
if (empty($ad) || empty($soyad) || empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Lütfen tüm alanları doldurun']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Geçersiz e-posta adresi']);
    exit;
}

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Şifre en az 6 karakter olmalıdır']);
    exit;
}

// Check if email exists
$user->email = $email;
if ($user->emailExists()) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Bu e-posta adresi zaten kayıtlı']);
    exit;
}

// Set user properties
$user->ad = $ad;
$user->soyad = $soyad;
$user->password = password_hash($password, PASSWORD_DEFAULT);

// Create user
if ($user->create()) {
    echo json_encode(['success' => true, 'message' => 'Kayıt başarıyla tamamlandı']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Kayıt işlemi sırasında bir hata oluştu']);
}
