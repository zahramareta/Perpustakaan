<?php
require_once __DIR__ . '/../init.php';
header('Content-Type: application/json');
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($user['role'] === 'pustakawan') {
        // pustakawan lihat semua peminjaman beserta info buku & user
        $stmt = $pdo->query("SELECT l.*, b.title, b.cover_url, u.username, u.full_name FROM loans l JOIN books b ON b.id=l.book_id JOIN users u ON u.id=l.user_id ORDER BY l.borrowed_at DESC");
        $data = $stmt->fetchAll();
        // tambahkan info denda kalkulatif saat ini untuk yang belum dikembalikan
        foreach ($data as &$r) {
            if ($r['status'] === 'borrowed') {
                // hitung denda sementara
                $due = $r['due_date'];
                if ($due) {
                    $stmt2 = $pdo->prepare("SELECT GREATEST(0, DATEDIFF(NOW(), ?)) AS days_over FROM DUAL");
                    $stmt2->execute([$due]);
                    $d = $stmt2->fetch();
                    $days = (int)$d['days_over'];
                    $r['calculated_fine'] = $days * FINE_PER_DAY;
                } else {
                    $r['calculated_fine'] = 0;
                }
            } else {
                $r['calculated_fine'] = (int)$r['fine_amount'];
            }
        }
        echo json_encode($data);
        exit;
    } else {
        // peminjam lihat riwayat sendiri
        $stmt = $pdo->prepare('SELECT l.*, b.title, b.cover_url, b.author FROM loans l JOIN books b ON b.id=l.book_id WHERE l.user_id=? ORDER BY l.borrowed_at DESC');
        $stmt->execute([$user['id']]);
        $data = $stmt->fetchAll();
        foreach ($data as &$r) {
            if ($r['status'] === 'borrowed' && $r['due_date']) {
                $stmt2 = $pdo->prepare("SELECT GREATEST(0, DATEDIFF(NOW(), ?)) AS days_over FROM DUAL");
                $stmt2->execute([$r['due_date']]);
                $d = $stmt2->fetch();
                $days = (int)$d['days_over'];
                $r['calculated_fine'] = $days * FINE_PER_DAY;
            } else {
                $r['calculated_fine'] = (int)$r['fine_amount'];
            }
        }
        echo json_encode($data);
        exit;
    }
}

$action = $_POST['action'] ?? '';
if ($action === 'borrow') {
    require_role('peminjam');
    $book_id = (int)($_POST['book_id'] ?? 0);

    // cek buku tersedia
    $stmt = $pdo->prepare("SELECT available_copies FROM books WHERE id=? LIMIT 1");
    $stmt->execute([$book_id]);
    $b = $stmt->fetch();
    if (!$b || $b['available_copies'] < 1) {
        echo json_encode(['ok' => false, 'message' => 'Buku tidak tersedia']);
        exit;
    }

    // cek apakah user masih meminjam buku yang sama dan belum dikembalikan
    $stmt = $pdo->prepare("SELECT id FROM loans WHERE user_id=? AND book_id=? AND status='borrowed' LIMIT 1");
    $stmt->execute([$user['id'], $book_id]);
    $exists = $stmt->fetch();

    if ($exists) {
        echo json_encode([
            'ok' => false,
            'message' => 'Kamu masih meminjam buku ini. Kembalikan dulu sebelum pinjam lagi.'
        ]);
        exit;
    }

    // buat peminjaman baru (7 hari)
    $stmt = $pdo->prepare("INSERT INTO loans (user_id, book_id, borrowed_at, due_date) VALUES (?,?,NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY))");
    $stmt->execute([$user['id'], $book_id]);

    // kurangi stok
    $stmt = $pdo->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE id=?");
    $stmt->execute([$book_id]);

    echo json_encode(['ok' => true, 'message' => 'Berhasil meminjam']);
    exit;
}


if ($action === 'return') {
    require_role('peminjam');
    $loan_id = (int)($_POST['loan_id'] ?? 0);

    // ambil loan
    $stmt = $pdo->prepare('SELECT * FROM loans WHERE id=? AND user_id=? AND status="borrowed"');
    $stmt->execute([$loan_id, $user['id']]);
    $loan = $stmt->fetch();
    if (!$loan) {
        echo json_encode(['ok' => false, 'message' => 'Peminjaman tidak ditemukan atau sudah dikembalikan']);
        exit;
    }

    // hitung denda berdasarkan due_date dan NOW()
    $due = $loan['due_date'];
    $days_over = 0;
    if ($due) {
        $stmt2 = $pdo->prepare("SELECT GREATEST(0, DATEDIFF(NOW(), ?)) AS days_over FROM DUAL");
        $stmt2->execute([$due]);
        $d = $stmt2->fetch();
        $days_over = (int)$d['days_over'];
    }
    $fine = $days_over * FINE_PER_DAY;

    // update loan: status, returned_at, fine_amount
    $stmt = $pdo->prepare('UPDATE loans SET status="returned", returned_at=NOW(), fine_amount=? WHERE id=?');
    $stmt->execute([$fine, $loan_id]);

    // update available copies
    $stmt = $pdo->prepare('UPDATE books SET available_copies=available_copies+1 WHERE id=?');
    $stmt->execute([$loan['book_id']]);

    echo json_encode(['ok' => true, 'message' => 'Buku dikembalikan', 'fine' => $fine, 'days_overdue' => $days_over]);
    exit;
}

if ($action === 'report') {
    // hanya pustakawan
    require_role('pustakawan');
    // filter melalui tanggal
    $from = $_POST['from'] ?? null; // 'YYYY-MM-DD'
    $to = $_POST['to'] ?? null;
    $where = "1=1";
    $params = [];
    if ($from) {
        $where .= " AND l.borrowed_at >= ?";
        $params[] = $from . " 00:00:00";
    }
    if ($to) {
        $where .= " AND l.borrowed_at <= ?";
        $params[] = $to . " 23:59:59";
    }
    $sql = "SELECT l.*, b.title, u.username, u.full_name FROM loans l JOIN books b ON b.id=l.book_id JOIN users u ON u.id=l.user_id WHERE $where ORDER BY l.borrowed_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // total denda
    $totalFine = 0;
    foreach ($rows as $r) {
        $totalFine += (int)$r['fine_amount'];
    }

    echo json_encode(['ok' => true, 'rows' => $rows, 'total_fine' => $totalFine]);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'message' => 'Aksi tidak dikenal']);
