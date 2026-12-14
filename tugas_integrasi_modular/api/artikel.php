
<?php

session_start();

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/auth.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

try {

    // METHOD GET: Mengambil daftar artikel
    if ($method === 'GET') {

        $sql = "SELECT id, judul, kategori_id, isi, status
                FROM artikel
                ORDER BY id DESC";

        $result = $conn->query($sql);

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // METHOD POST: Menambahkan artikel
    if ($method === 'POST') {

        // Memastikan pengguna sudah login
        if (!Auth::check()) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Anda harus login terlebih dahulu.'
            ]);

            exit;
        }

        // Membaca data JSON
        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Format JSON tidak valid.'
            ]);

            exit;
        }

        // Mengambil data
        $judul = trim($input['judul'] ?? '');
        $kategori_id = (int)($input['kategori_id'] ?? 0);
        $isi = trim($input['isi'] ?? '');
        $status = $input['status'] ?? 'Draft';

        // Validasi data
        if (
            $judul === '' ||
            $kategori_id <= 0 ||
            $isi === '' ||
            !in_array($status, ['Draft', 'Publikasi'], true)
        ) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Data artikel tidak valid.'
            ]);

            exit;
        }

        // Menyimpan artikel
        $stmt = $conn->prepare(
            "INSERT INTO artikel (judul, kategori_id, isi, status)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            'siss',
            $judul,
            $kategori_id,
            $isi,
            $status
        );

        $stmt->execute();

        $id = $stmt->insert_id;

        $stmt->close();

        http_response_code(201);

        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan.',
            'id' => $id
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    // METHOD selain GET dan POST
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan.'
    ]);

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server.'
    ]);

}
