<?php
// Khởi tạo session
session_start();
// Khởi tạo đối tượng
ob_start();

include_once "Config/connect.php";

include_once "Layouts/Master/admin.php";
//if (isset($_SESSION["username"]) && isset($_SESSION["password"])) {
//    include_once "Layouts/Master/admin.php";
//}
//else {
//    include_once "Layouts/Master/login.php";
//}


?>