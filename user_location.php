<?php
require_once 'config.php';

ensureLocationColumns($conn);

// GET  user_location.php?user_id=1  -> ambil titik lokasi rumah
// POST user_location.php            -> simpan titik lokasi rumah {user_id, latitude, longitude}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $userId = intval($_GET['user_id'] ?? 0);
    if ($userId <= 0) {
        sendResponse(400, ["success" => false, "message" => "user_id wajib diisi."]);
    }

    $stmt = $conn->prepare("SELECT latitude, longitude FROM users WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $userId]);
    $row = $stmt->fetch();
    if (!$row) {
        sendResponse(404, ["success" => false, "message" => "Akun tidak ditemukan."]);
    }

    sendResponse(200, [
        "success" => true,
        "latitude" => $row['latitude'] !== null ? (float)$row['latitude'] : null,
        "longitude" => $row['longitude'] !== null ? (float)$row['longitude'] : null
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = getJsonInput();
    $userId = intval($data['user_id'] ?? 0);
    $lat = isset($data['latitude']) ? floatval($data['latitude']) : null;
    $lng = isset($data['longitude']) ? floatval($data['longitude']) : null;

    if ($userId <= 0 || $lat === null || $lng === null) {
        sendResponse(400, ["success" => false, "message" => "user_id, latitude, dan longitude wajib diisi."]);
    }
    if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
        sendResponse(400, ["success" => false, "message" => "Koordinat di luar jangkauan."]);
    }

    $stmt = $conn->prepare("UPDATE users SET latitude = :lat, longitude = :lng WHERE id = :id AND role = 'warga'");
    $stmt->execute([':lat' => $lat, ':lng' => $lng, ':id' => $userId]);

    sendResponse(200, [
        "success" => true,
        "message" => "Titik lokasi rumah berhasil disimpan.",
        "latitude" => $lat,
        "longitude" => $lng
    ]);
}

sendResponse(405, ["success" => false, "message" => "Metode tidak diizinkan."]);
?>