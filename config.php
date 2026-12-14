<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host = "localhost";
$db_name = "pilahin";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Koneksi database gagal: " . $e->getMessage()
    ]);
    exit();
}

function getJsonInput() {
    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function sendResponse($statusCode, $payload) {
    http_response_code($statusCode);
    echo json_encode($payload);
    exit();
}

// Pastikan kolom koordinat rumah warga tersedia (dibuat otomatis kalau belum ada)
function ensureLocationColumns($conn) {
    try {
        $cols = $conn->query("SHOW COLUMNS FROM users")->fetchAll();
        $names = array_map(function ($c) { return $c['Field']; }, $cols);
        if (!in_array('latitude', $names)) {
            $conn->exec("ALTER TABLE users ADD COLUMN latitude DECIMAL(10,7) NULL DEFAULT NULL");
        }
        if (!in_array('longitude', $names)) {
            $conn->exec("ALTER TABLE users ADD COLUMN longitude DECIMAL(10,7) NULL DEFAULT NULL");
        }
    } catch (Exception $e) {
        // abaikan; endpoint terkait akan melaporkan error sendiri bila kolom benar-benar tidak ada
    }
}
?>