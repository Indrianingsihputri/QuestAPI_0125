<?php
// COMMIT 25: feat(backend): initialize database connection and headers in deleteTM.php
include_once "koneksi.php";

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// COMMIT 26: feat(backend): add ID parameter validation in deleteTM.php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // COMMIT 27: feat(backend): execute DELETE query and return JSON status in deleteTM.php
    $query = mysqli_query($koneksi, "DELETE FROM teman WHERE id = '$id'");

    if (mysqli_affected_rows($koneksi) > 0) {
        http_response_code(200);
        echo json_encode(['message' => 'Data berhasil dihapus']);
    } else {
        http_response_code(404);
        echo json_encode(['message' => 'Data tidak ditemukan']);
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid ID']);
}

mysqli_close($koneksi);
?>