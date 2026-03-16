<?php
include_once "../../Config/connect.php";
$ord_id = $_GET["ord_id"];
$ord_status = $_GET["ord_status"];

$sql_check = "SELECT ord_status FROM tbl_order WHERE ord_id = '$ord_id'";
$result_check = mysqli_query($connect, $sql_check);
$row_check = mysqli_fetch_array($result_check);

if ($row_check['ord_status'] == 2 || $row_check['ord_status'] == 3) {
    header('location:../../index.php?pagelayout=order_detail&ord_id=' . $ord_id . '&ord_status=' . $row_check['ord_status']);
}else {
    if ($ord_status == 6) {
        $sql_get_products = "SELECT prd_id, ord_detail_amount FROM tbl_order_detail WHERE ord_id = $ord_id";
        $result_products = mysqli_query($connect, $sql_get_products);

        while ($row = mysqli_fetch_assoc($result_products)) {
            $prd_id = $row['prd_id'];
            $amount = $row['ord_detail_amount'];

            // Cập nhật lại số lượng tồn kho
            $sql_update_stock = "UPDATE tbl_product SET prd_quantity = prd_quantity + $amount WHERE prd_id = $prd_id";
            mysqli_query($connect, $sql_update_stock);
        }
    }
    $sql = "UPDATE tbl_order SET ord_status = $ord_status WHERE ord_id = $ord_id";
    mysqli_query($connect, $sql);
    header('location:../../index.php?pagelayout=order_detail&ord_id=' . $ord_id . '&ord_status=' . $ord_status);
}

?>