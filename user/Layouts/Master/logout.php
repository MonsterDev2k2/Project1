<?php
session_start();
unset($_SESSION['cus_username']);
unset($_SESSION['cus_password']);
header("location:../../index.php");

?>