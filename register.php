<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, ["success" => false, "message" => "Metode tidak diizinkan."]);
}

$data = getJsonInput();

$name = trim($data['name'] ?? '');
$email = trim(strtolower($data['email'] ?? ''));
$password = $data['password'] ?? '';
$role = $data['role'] ?? '';

if ($name === '' || $email === '' || $password === '' || !in_array($role, ['warga', 'petugas'])) {
    sendResponse(400, ["success" => false, "message" => "Nama, email, password, dan role (warga/petugas) wajib diisi."]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(400, ["success" => false, "message" => "Format email tidak valid."]);
}

if (strlen($password) < 6) {
    sendResponse(400, ["success" => false, "message" => "Password minimal 6 karakter."]);
}

$kkNumber = null;
$address = null;
$houseNumber = null;
$officerIdNumber = null;
$verificationStatus = 'pending';

if ($role === 'warga') {
    $kkNumber = trim($data['kk_number'] ?? '');
    $address = trim($data['address'] ?? '');
    $houseNumber = trim($data['house_number'] ?? '');

    if ($kkNumber === '' || $address === '' || $houseNumber === '') {
        sendResponse(400, ["success" => false, "message" => "Warga wajib mengisi Nomor KK, Alamat, dan Nomor Rumah."]);
    }
    $verificationStatus = 'approved';
} else {
    $officerIdNumber = trim($data['officer_id_number'] ?? '');
    if ($officerIdNumber === '') {
        sendResponse(400, ["success" => false, "message" => "Petugas wajib mengisi Nomor Identitas Petugas."]);
    }
    $verificationStatus = 'pending';
}

// Cek apakah email sudah terdaftar
$stmtCheck = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
$stmtCheck->execute([':email' => $email]);
if ($stmtCheck->fetch()) {
    sendResponse(409, ["success" => false, "message" => "Email sudah terdaftar."]);
}

$passwordHash = password_hash($password, PASSWORD_BCRYPT);

$sql = "INSERT INTO users (name, email, password_hash, role, kk_number, address, house_number, officer_id_number, verification_status)
        VALUES (:name, :email, :password_hash, :role, :kk_number, :address, :house_number, :officer_id_number, :verification_status)";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':password_hash' => $passwordHash,
    ':role' => $role,
    ':kk_number' => $kkNumber,
    ':address' => $address,
    ':house_number' => $houseNumber,
    ':officer_id_number' => $officerIdNumber,
    ':verification_status' => $verificationStatus
]);

$msg = ($role === 'petugas')
    ? "Pendaftaran petugas berhasil. Tunggu persetujuan admin sebelum login."
    : "Pendaftaran warga berhasil! Silakan login.";

sendResponse(201, [
    "success" => true,
    "message" => $msg,
    "verification_status" => $verificationStatus
]);
?>