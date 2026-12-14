<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';

function formatEtaWindow() {
    $start = time() + (90 * 60);
    $end = $start + (60 * 60);
    return date('H:i', $start) . ' – ' . date('H:i', $end);
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmtUsers = $conn->query("
        SELECT DISTINCT u.id, u.name, u.email, u.kk_number, u.address, u.house_number
        FROM users u
        INNER JOIN waste_items w ON w.user_id = u.id
        WHERE u.role = 'warga' AND w.submission_status IN ('pending', 'approved', 'returned')
        ORDER BY u.id ASC
    ");
    $wargaList = $stmtUsers->fetchAll();

    $submissions = [];
    foreach ($wargaList as $w) {
        $stmtItems = $conn->prepare("
            SELECT * FROM waste_items
            WHERE user_id = :user_id AND submission_status IN ('pending', 'approved', 'returned')
            ORDER BY id ASC
        ");
        $stmtItems->execute([':user_id' => $w['id']]);
        $items = $stmtItems->fetchAll();

        $subStatus = 'pending';
        $etaWindow = null;
        foreach ($items as $it) {
            if (!empty($it['eta_window'])) {
                $etaWindow = $it['eta_window'];
            }
            if ($it['submission_status'] === 'returned') {
                $subStatus = 'returned';
                break;
            }
            if ($it['submission_status'] === 'pending') {
                $subStatus = 'pending';
            } elseif ($it['submission_status'] === 'approved' && $subStatus !== 'pending') {
                $subStatus = 'approved';
            }
        }

        $submissions[] = [
            'warga_id' => (int)$w['id'],
            'name' => $w['name'],
            'email' => $w['email'],
            'kk_number' => $w['kk_number'],
            'address' => $w['address'],
            'house_number' => $w['house_number'],
            'submission_status' => $subStatus,
            'eta_window' => $etaWindow,
            'items' => $items,
        ];
    }

    sendResponse(200, [
        "success" => true,
        "submissions" => $submissions
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = getJsonInput();
    $action = $data['action'] ?? '';

    if ($action === 'rate_item') {
        $itemId = intval($data['item_id'] ?? 0);
        $reviewStatus = $data['review_status'] ?? '';

        if ($itemId <= 0 || !in_array($reviewStatus, ['ok', 'blur', 'wrong'])) {
            sendResponse(400, ["success" => false, "message" => "Parameter item_id atau review_status tidak valid."]);
        }

        $stmt = $conn->prepare("UPDATE waste_items SET review_status = :rev WHERE id = :id");
        $stmt->execute([
            ':rev' => $reviewStatus,
            ':id' => $itemId
        ]);

        sendResponse(200, ["success" => true, "message" => "Penilaian item disimpan."]);
    }

    if ($action === 'approve_warga') {
        $wargaId = intval($data['warga_id'] ?? 0);
        if ($wargaId <= 0) {
            sendResponse(400, ["success" => false, "message" => "warga_id wajib diisi."]);
        }

        $stmtCheck = $conn->prepare("SELECT id, name, house_number, address FROM users WHERE id = :id AND role = 'warga' LIMIT 1");
        $stmtCheck->execute([':id' => $wargaId]);
        $warga = $stmtCheck->fetch();
        if (!$warga) {
            sendResponse(404, ["success" => false, "message" => "Warga tidak ditemukan."]);
        }

        $eta = formatEtaWindow();

        $stmtUpd = $conn->prepare("
            UPDATE waste_items
            SET submission_status = 'approved', eta_window = :eta
            WHERE user_id = :user_id AND submission_status IN ('pending', 'approved', 'returned')
        ");
        $stmtUpd->execute([
            ':eta' => $eta,
            ':user_id' => $wargaId
        ]);

        $houseLabel = $warga['house_number'] ? $warga['name'] . ' · ' . $warga['house_number'] : $warga['name'];

        $stmtNotifWarga = $conn->prepare("INSERT INTO notifications (target_role, user_id, message) VALUES ('warga', :user_id, :msg)");
        $stmtNotifWarga->execute([
            ':user_id' => $wargaId,
            ':msg' => "✅ Disetujui admin! Petugas tiba sekitar {$eta}."
        ]);

        $stmtNotifPetugas = $conn->prepare("INSERT INTO notifications (target_role, user_id, message) VALUES ('petugas', NULL, :msg)");
        $stmtNotifPetugas->execute([
            ':msg' => "{$houseLabel} siap diambil · estimasi {$eta}"
        ]);

        sendResponse(200, [
            "success" => true,
            "message" => "Disetujui · warga & petugas diberi notifikasi",
            "eta_window" => $eta
        ]);
    }

    if ($action === 'return_warga') {
        $wargaId = intval($data['warga_id'] ?? 0);
        if ($wargaId <= 0) {
            sendResponse(400, ["success" => false, "message" => "warga_id wajib diisi."]);
        }

        $stmtUpd = $conn->prepare("
            UPDATE waste_items
            SET submission_status = 'returned', eta_window = NULL
            WHERE user_id = :user_id AND submission_status IN ('pending', 'approved', 'returned')
        ");
        $stmtUpd->execute([':user_id' => $wargaId]);

        $stmtNotifWarga = $conn->prepare("INSERT INTO notifications (target_role, user_id, message) VALUES ('warga', :user_id, :msg)");
        $stmtNotifWarga->execute([
            ':user_id' => $wargaId,
            ':msg' => "❌ Sampahmu dikembalikan admin. Cek alasannya di tab Ambil."
        ]);

        sendResponse(200, [
            "success" => true,
            "message" => "Dikembalikan ke warga"
        ]);
    }

    sendResponse(400, ["success" => false, "message" => "Aksi tidak dikenali."]);
}

sendResponse(405, ["success" => false, "message" => "Metode tidak diizinkan."]);
?>