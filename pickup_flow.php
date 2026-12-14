<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';

function formatDateLabelId() {
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $w = (int)date('w');
    $d = (int)date('j');
    $m = (int)date('n');
    return ($days[$w] ?? '') . ' ' . $d . ' ' . ($months[$m] ?? '');
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $mode = $_GET['mode'] ?? 'warga';

    if ($mode === 'petugas') {
        ensureLocationColumns($conn);
        $stmtWarga = $conn->query("
            SELECT u.id, u.name, u.address, u.house_number, u.latitude, u.longitude,
                   MAX(CASE WHEN w.submission_status = 'approved' THEN 1 ELSE 0 END) AS is_approved,
                   MAX(w.eta_window) AS eta_window,
                   COUNT(CASE WHEN w.submission_status = 'approved' THEN w.id END) AS approved_count,
                   SUM(CASE WHEN w.category = 'org' THEN 1 ELSE 0 END) AS org_count,
                   SUM(CASE WHEN w.category = 'non' THEN 1 ELSE 0 END) AS non_count,
                   SUM(CASE WHEN w.category = 'res' THEN 1 ELSE 0 END) AS res_count
            FROM users u
            LEFT JOIN waste_items w ON w.user_id = u.id AND w.submission_status IN ('pending', 'approved', 'returned')
            WHERE u.role = 'warga'
            GROUP BY u.id, u.name, u.address, u.house_number, u.latitude, u.longitude
            ORDER BY u.id ASC
        ");
        $routes = $stmtWarga->fetchAll();

        $stmtNotif = $conn->query("
            SELECT id, message, created_at
            FROM notifications
            WHERE target_role = 'petugas'
            ORDER BY id DESC
            LIMIT 5
        ");
        $notifications = $stmtNotif->fetchAll();

        sendResponse(200, [
            "success" => true,
            "routes" => $routes,
            "notifications" => $notifications
        ]);
    }

    $userId = intval($_GET['user_id'] ?? 0);
    if ($userId <= 0) {
        sendResponse(400, ["success" => false, "message" => "user_id wajib diisi."]);
    }

    $stmtItems = $conn->prepare("SELECT * FROM waste_items WHERE user_id = :user_id ORDER BY id DESC");
    $stmtItems->execute([':user_id' => $userId]);
    $items = $stmtItems->fetchAll();

    $stmtNotif = $conn->prepare("
        SELECT id, message, created_at
        FROM notifications
        WHERE target_role = 'warga' AND user_id = :user_id
        ORDER BY id DESC
        LIMIT 8
    ");
    $stmtNotif->execute([':user_id' => $userId]);
    $notifications = $stmtNotif->fetchAll();

    sendResponse(200, [
        "success" => true,
        "items" => $items,
        "notifications" => $notifications
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = getJsonInput();
    $action = $data['action'] ?? '';

    if ($action === 'remind_warga') {
        $wargaId = intval($data['warga_id'] ?? 0);
        if ($wargaId <= 0) {
            sendResponse(400, ["success" => false, "message" => "warga_id wajib diisi."]);
        }

        $stmtCheck = $conn->prepare("SELECT id, name, house_number FROM users WHERE id = :id AND role = 'warga' LIMIT 1");
        $stmtCheck->execute([':id' => $wargaId]);
        $warga = $stmtCheck->fetch();
        if (!$warga) {
            sendResponse(404, ["success" => false, "message" => "Akun warga tidak ditemukan."]);
        }

        $msg = "🚛 Petugas sedang menuju lokasimu sekarang! Silakan siapkan sampah di depan rumah.";
        $stmtNotif = $conn->prepare("INSERT INTO notifications (target_role, user_id, message) VALUES ('warga', :user_id, :msg)");
        $stmtNotif->execute([
            ':user_id' => $wargaId,
            ':msg' => $msg
        ]);

        sendResponse(200, [
            "success" => true,
            "message" => "Notifikasi pengingat 'Ambil sekarang' telah dikirim ke {$warga['name']} ✓"
        ]);
    }

    $userId = intval($data['user_id'] ?? 0);
    if ($userId <= 0) {
        sendResponse(400, ["success" => false, "message" => "user_id wajib diisi."]);
    }

    if ($action === 'submit') {
        $stmt = $conn->prepare("
            UPDATE waste_items
            SET submission_status = 'pending', review_status = 'unreviewed', eta_window = NULL
            WHERE user_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        sendResponse(200, ["success" => true, "message" => "Dikirim ke admin ⏳"]);
    }

    if ($action === 'cancel') {
        $stmt = $conn->prepare("
            UPDATE waste_items
            SET submission_status = 'draft', review_status = 'unreviewed', eta_window = NULL
            WHERE user_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        sendResponse(200, ["success" => true, "message" => "Pengiriman dibatalkan."]);
    }

    if ($action === 'redo_bad') {
        $stmtDel = $conn->prepare("
            DELETE FROM waste_items
            WHERE user_id = :user_id AND review_status IN ('blur', 'wrong')
        ");
        $stmtDel->execute([':user_id' => $userId]);

        $stmtReset = $conn->prepare("
            UPDATE waste_items
            SET submission_status = 'draft', review_status = 'unreviewed', eta_window = NULL
            WHERE user_id = :user_id
        ");
        $stmtReset->execute([':user_id' => $userId]);

        sendResponse(200, ["success" => true, "message" => "Item bermasalah dihapus. Silakan pilah ulang."]);
    }

    if ($action === 'mark_picked') {
        $stmtGet = $conn->prepare("SELECT * FROM waste_items WHERE user_id = :user_id ORDER BY id ASC");
        $stmtGet->execute([':user_id' => $userId]);
        $currentItems = $stmtGet->fetchAll();

        $dateLabel = formatDateLabelId();

        $conn->beginTransaction();
        try {
            $stmtLog = $conn->prepare("
                INSERT INTO waste_logs (user_id, name, emoji, category, picked_date_label)
                VALUES (:user_id, :name, :emoji, :category, :date_label)
            ");

            foreach ($currentItems as $it) {
                $stmtLog->execute([
                    ':user_id' => $userId,
                    ':name' => $it['name'],
                    ':emoji' => $it['emoji'],
                    ':category' => $it['category'],
                    ':date_label' => $dateLabel
                ]);
            }

            $stmtDel = $conn->prepare("DELETE FROM waste_items WHERE user_id = :user_id");
            $stmtDel->execute([':user_id' => $userId]);

            $conn->commit();
        } catch (Exception $e) {
            $conn->rollBack();
            sendResponse(500, ["success" => false, "message" => "Gagal memindahkan ke catatan: " . $e->getMessage()]);
        }

        sendResponse(200, ["success" => true, "message" => "Foto hari ini direset. Catatan tersimpan ✓"]);
    }

    sendResponse(400, ["success" => false, "message" => "Aksi tidak dikenali."]);
}

sendResponse(405, ["success" => false, "message" => "Metode tidak diizinkan."]);
?>