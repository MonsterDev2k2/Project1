<?php
// Khởi tạo session
session_start();
// Khởi tạo đối tượng
ob_start();

$hostname = "localhost";
$username = "root";
$password = "";
$databaseName = "project_1";
$connect = mysqli_connect($hostname, $username, $password, $databaseName);
if (isset($_SESSION["username"]) && isset($_SESSION["password"])) {
    include_once "Layouts/Master/admin.php";
}
else {
    include_once "Layouts/Master/login.php";
}


?>