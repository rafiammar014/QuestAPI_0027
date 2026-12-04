<?php
include_once "koneks.php";

$result = mysqli_query($conn, "SELECT * FROM teman");
$json = array();

while ($row = mysqli_fetch_assoc($result)) {
    $row['id'] = (int)$row['id'];
    $json[] = $row;
}

header('Content-Type: application/json');
echo json_encode($json);
mysqli_close($conn);
?>
