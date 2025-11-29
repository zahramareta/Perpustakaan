<?php
require_once __DIR__ . '/../init.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // jika ada ?id= kita kembalikan detail buku
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
        $stmt->execute([$id]);
        $book = $stmt->fetch();
        echo json_encode($book ?: []);
        exit;
    }

    // list semua buku (urut terbaru)
    $stmt = $pdo->query('SELECT * FROM books ORDER BY created_at DESC');
    $books = $stmt->fetchAll();
    echo json_encode($books);
    exit;
}

$action = $_POST['action'] ?? '';
if ($action === 'create') {
    require_role('pustakawan');
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $description = $_POST['description'] ?? null;
    $cover_url = $_POST['cover_url'] ?? null;
    $total = max(1, (int)($_POST['total_copies'] ?? 1));
    $stmt = $pdo->prepare('INSERT INTO books (title, author, description, cover_url, total_copies, available_copies) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$title, $author, $description, $cover_url, $total, $total]);
    echo json_encode(['ok' => true, 'message' => 'Buku ditambahkan']);
    exit;
}

if ($action === 'update') {
    require_role('pustakawan');
    $id = (int)($_POST['id'] ?? 0);
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $description = $_POST['description'] ?? null;
    $cover_url = $_POST['cover_url'] ?? null;
    $total = max(1, (int)($_POST['total_copies'] ?? 1));

    $stmt = $pdo->prepare('SELECT total_copies, available_copies FROM books WHERE id=?');
    $stmt->execute([$id]);
    $b = $stmt->fetch();
    if (!$b) {
        echo json_encode(['ok' => false, 'message' => 'Buku tidak ditemukan']);
        exit;
    }
    $delta = $total - $b['total_copies'];
    $new_available = $b['available_copies'] + $delta;
    if ($new_available < 0) $new_available = 0;

    $stmt = $pdo->prepare('UPDATE books SET title=?, author=?, description=?, cover_url=?, total_copies=?, available_copies=? WHERE id=?');
    $stmt->execute([$title, $author, $description, $cover_url, $total, $new_available, $id]);
    echo json_encode(['ok' => true, 'message' => 'Buku diperbarui']);
    exit;
}

if ($action === 'delete') {
    require_role('pustakawan');
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM books WHERE id=?');
    $stmt->execute([$id]);
    echo json_encode(['ok' => true, 'message' => 'Buku dihapus']);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'message' => 'Aksi tidak dikenal']);
