<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "umyTI";

$conn = mysqli_connect($server, $user, $password, $database);
if (!$conn) {
    die(json_encode(['error' => 'Koneksi database gagal: ' . mysqli_connect_error()]));
}
?>
