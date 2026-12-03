<?php
include_once "koneksi.php";

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
	$inputData = json_decode(file_get_contents('php://input'), true);

    if ($inputData !== null) {
        $nama   = isset($inputData['nama']) ? mysqli_real_escape_string($koneksi, $inputData['nama']) : '';
        $alamat = isset($inputData['alamat']) ? mysqli_real_escape_string($koneksi, $inputData['alamat']) : '';
        $telpon = isset($inputData['telpon']) ? mysqli_real_escape_string($koneksi, $inputData['telpon']) : '';
}
?>