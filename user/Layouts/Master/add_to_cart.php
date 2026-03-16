<?php
session_start();

$prd_id = $_GET['prd_id'];
//Kiểm tra sản phẩm đã được thêm vào giỏ hàng chưa
if(isset($_SESSION['cart'][$prd_id])){
    $_SESSION['cart'][$prd_id] += $_SESSION['qtt'];
}
else {
    $_SESSION['cart'][$prd_id] = $_SESSION['qtt'];
}
header('location: ../../index.php?pagelayout=cart');
?>