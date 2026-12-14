<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(405, ["success" => false, "message" => "Metode tidak diizinkan."]);
}

$userId = intval($_GET['user_id'] ?? 0);
if ($userId <= 0) {
    sendResponse(400, ["success" => false, "message" => "user_id wajib diisi."]);
}

$stmt = $conn->prepare("
    SELECT id, user_id, name, emoji, category, picked_date_label, picked_at
    FROM waste_logs
    WHERE user_id = :user_id
    ORDER BY id DESC
");
$stmt->execute([':user_id' => $userId]);
$logs = $stmt->fetchAll();

sendResponse(200, [
    "success" => true,
    "logs" => $logs
]);
?>