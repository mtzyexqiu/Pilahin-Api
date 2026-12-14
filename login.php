<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, ["success" => false, "message" => "Metode tidak diizinkan."]);
}

$data = getJsonInput();
$email = trim(strtolower($data['email'] ?? ''));
$password = $data['password'] ?? '';

if ($email === '' || $password === '') {
    sendResponse(400, ["success" => false, "message" => "Email dan password wajib diisi."]);
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    sendResponse(401, ["success" => false, "message" => "Email atau password salah."]);
}

if ($user['verification_status'] === 'pending') {
    sendResponse(403, ["success" => false, "message" => "Akunmu masih menunggu persetujuan admin."]);
}

if ($user['verification_status'] === 'rejected') {
    sendResponse(403, ["success" => false, "message" => "Pengajuan akunmu ditolak oleh admin."]);
}

unset($user['password_hash']);

sendResponse(200, [
    "success" => true,
    "message" => "Login berhasil.",
    "user" => $user
]);
?>