<?php
include_once "koneksi.php";

header('Content-Type: application/json');

$result = mysqli_query($koneksi, "SELECT * FROM teman ORDER BY nama");
$json = array();

while ($row = mysqli_fetch_assoc($result)) {
    $row['id'] = (int)$row['id'];
    $json[] = $row;
}

echo json_encode($json);

mysqli_close($koneksi);
?>