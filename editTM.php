<?php
// COMMIT 22: feat(backend): initialize database connection and headers in editTM.php
include_once "koneksi.php";

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // COMMIT 23: feat(backend): parse and sanitize JSON payload in editTM.php
    $inputData = json_decode(file_get_contents('php://input'), true);

    if ($inputData !== null) {
        $nama   = isset($inputData['nama']) ? mysqli_real_escape_string($koneksi, $inputData['nama']) : '';
        $alamat = isset($inputData['alamat']) ? mysqli_real_escape_string($koneksi, $inputData['alamat']) : '';
        $telpon = isset($inputData['telpon']) ? mysqli_real_escape_string($koneksi, $inputData['telpon']) : '';

        // COMMIT 24: feat(backend): execute UPDATE query and return JSON response in editTM.php
        $query = mysqli_query($koneksi, "UPDATE teman SET nama = '$nama', alamat = '$alamat', telpon = '$telpon' WHERE id = '$id'");

        if ($query) {
            http_response_code(200);
            echo json_encode(['message' => 'Data berhasil di-update']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Data tidak ditemukan']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid JSON data']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid ID']);
}

mysqli_close($koneksi);
?>