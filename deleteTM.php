<?php
	include_once "koneksi.php";

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {}
?>