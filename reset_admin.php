<?php
require_once 'config.php';

$hash = password_hash('admin123', PASSWORD_BCRYPT);
$stmt = $conn->prepare("UPDATE users SET password_hash = :hash, verification_status = 'approved' WHERE email = 'admin@pilahin.local'");
$stmt->execute([':hash' => $hash]);

sendResponse(200, [
    "success" => true,
    "message" => "Password admin@pilahin.local berhasil disetel ke: admin123"
]);
?>