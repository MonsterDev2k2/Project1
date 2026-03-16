<?php
$cate_id = $_GET['cate_id'];
$sql = "DELETE FROM tbl_category WHERE cate_id = $cate_id";
mysqli_query($connect, $sql);
header('location: ?pagelayout=catemanage');

?>