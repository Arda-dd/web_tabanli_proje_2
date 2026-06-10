<?php
session_start();
header('Content-Type: application/json');

include_once '../config/database.php';
include_once '../models/users.php';

$database = new Database();
$db = $database->getConnection();

$user = new User($db);

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Lütfen e-posta ve şifrenizi girin']);
    exit;
}

$user->email = $email;
$userData = $user->findByEmail();

if ($userData && password_verify($password, $userData['password'])) {
    // Password is correct, start session
    $_SESSION['user_id'] = $userData['id'];
    $_SESSION['user_ad'] = $userData['ad'];
    $_SESSION['user_soyad'] = $userData['soyad'];
    $_SESSION['user_email'] = $userData['email'];

    echo json_encode([
        'success' => true, 
        'message' => 'Giriş başarılı',
        'user' => [
            'ad' => $userData['ad'],
            'soyad' => $userData['soyad']
        ]
    ]);
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'E-posta veya şifre hatalı']);
}
