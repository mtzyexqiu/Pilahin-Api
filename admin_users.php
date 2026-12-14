<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $conn->query("
        SELECT id, name, email, role, kk_number, address, house_number, officer_id_number, verification_status, created_at
        FROM users
        WHERE role = 'petugas'
        ORDER BY id DESC
    ");
    $officers = $stmt->fetchAll();

    sendResponse(200, [
        "success" => true,
        "officers" => $officers
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = getJsonInput();
    $userId = intval($data['user_id'] ?? 0);
    $status = trim($data['status'] ?? '');

    if ($userId <= 0 || !in_array($status, ['approved', 'rejected'])) {
        sendResponse(400, ["success" => false, "message" => "Parameter user_id atau status tidak valid."]);
    }

    $stmtCheck = $conn->prepare("SELECT id, name, role FROM users WHERE id = :id LIMIT 1");
    $stmtCheck->execute([':id' => $userId]);
    $targetUser = $stmtCheck->fetch();

    if (!$targetUser || $targetUser['role'] !== 'petugas') {
        sendResponse(404, ["success" => false, "message" => "Akun petugas tidak ditemukan."]);
    }

    $stmtUpd = $conn->prepare("UPDATE users SET verification_status = :status WHERE id = :id");
    $stmtUpd->execute([
        ':status' => $status,
        ':id' => $userId
    ]);

    $label = $status === 'approved' ? 'disetujui' : 'ditolak';
    sendResponse(200, [
        "success" => true,
        "message" => "Akun petugas {$targetUser['name']} berhasil {$label}."
    ]);
}

sendResponse(405, ["success" => false, "message" => "Metode tidak diizinkan."]);
?>