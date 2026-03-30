<?php

// Thay thông tin này theo Laragon/mật khẩu của bạn
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = ''; // nếu bạn có password thì nhập vào đây
$dbName = 'techshop';

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>