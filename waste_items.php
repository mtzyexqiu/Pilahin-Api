<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $userId = intval($_GET['user_id'] ?? 0);
    if ($userId <= 0) {
        sendResponse(400, ["success" => false, "message" => "user_id wajib diisi."]);
    }

    $stmt = $conn->prepare("SELECT * FROM waste_items WHERE user_id = :user_id ORDER BY id DESC");
    $stmt->execute([':user_id' => $userId]);
    $items = $stmt->fetchAll();

    sendResponse(200, [
        "success" => true,
        "items" => $items
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Mendukung FormData (multipart) maupun JSON
    $isMultipart = isset($_POST['user_id']) || isset($_POST['category']);
    $data = $isMultipart ? $_POST : getJsonInput();

    $userId = intval($data['user_id'] ?? 0);
    $name = trim($data['name'] ?? '');
    $emoji = trim($data['emoji'] ?? '♻️');
    $category = trim($data['category'] ?? '');

    if ($userId <= 0 || $name === '' || !in_array($category, ['org', 'non', 'res'])) {
        sendResponse(400, ["success" => false, "message" => "Data sampah tidak lengkap atau kategori tidak valid."]);
    }

    $photoPath = null;

    // 1) Jika upload via FormData file ('photo')
    if (isset($_FILES['photo']) && is_array($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['photo']['tmp_name'];
        $origName = $_FILES['photo']['name'] ?? 'foto.jpg';
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $ext = 'jpg';
        }
        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }

        $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0777, true);
        }

        $filename = 'waste_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;

        if (@move_uploaded_file($tmpName, $fullPath)) {
            $photoPath = 'uploads/' . $filename;
        } else {
            sendResponse(500, ["success" => false, "message" => "Gagal memindahkan file foto ke folder uploads."]);
        }
    } elseif (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        sendResponse(400, ["success" => false, "message" => "Upload foto gagal (kode error: " . $_FILES['photo']['error'] . ")."]);
    }

    // 2) Fallback jika dikirim base64 via JSON
    $photoData = $data['photo_data'] ?? null;
    if ($photoPath === null && is_string($photoData) && preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/i', $photoData, $matches)) {
        $parts = explode(',', $photoData, 2);
        if (count($parts) === 2) {
            $ext = strtolower($matches[1]);
            if ($ext === 'jpeg') {
                $ext = 'jpg';
            }

            $uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $filename = 'waste_' . $userId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $fullPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
            $decoded = base64_decode($parts[1], true);

            if ($decoded !== false && strlen($decoded) > 0 && @file_put_contents($fullPath, $decoded) !== false) {
                $photoPath = 'uploads/' . $filename;
            } else {
                sendResponse(500, ["success" => false, "message" => "Gagal menyimpan file foto ke folder uploads."]);
            }
        }
    }

    $stmtInsert = $conn->prepare("INSERT INTO waste_items (user_id, name, emoji, category, photo_path, submission_status, review_status)
                                  VALUES (:user_id, :name, :emoji, :category, :photo_path, 'draft', 'unreviewed')");
    $stmtInsert->execute([
        ':user_id' => $userId,
        ':name' => $name,
        ':emoji' => $emoji,
        ':category' => $category,
        ':photo_path' => $photoPath
    ]);

    $newId = (int)$conn->lastInsertId();
    $stmtGet = $conn->prepare("SELECT * FROM waste_items WHERE id = :id LIMIT 1");
    $stmtGet->execute([':id' => $newId]);
    $createdItem = $stmtGet->fetch();

    sendResponse(201, [
        "success" => true,
        "message" => "Sampah berhasil disimpan.",
        "item" => $createdItem
    ]);
}

sendResponse(405, ["success" => false, "message" => "Metode tidak diizinkan."]);
?>