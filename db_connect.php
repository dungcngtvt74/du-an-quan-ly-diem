<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "quan_ly_diem";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
echo "Kết nối hệ thống thành công!";
?>
