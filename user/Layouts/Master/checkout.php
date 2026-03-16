<?php

$cus_username = $_SESSION['cus_username'];
$sql = "SELECT * FROM tbl_customer WHERE cus_username = '$cus_username'";
$query = mysqli_query($connect, $sql);
foreach ($query as $value) {
    $customer_id = $value['cus_id'];
}
$staff_id = 1;
date_default_timezone_set('Asia/Ho_Chi_Minh');
$ord_buy_date = date("Y-m-d H:i:s");
$ord_total_price = $_SESSION['total_price'];
$ord_status = 1;
$sql_add_order = "INSERT INTO tbl_order (`customer_id`,`staff_id`,`ord_buy_date`,`ord_total_price`,`ord_status`) 
                  VALUES ($customer_id, $staff_id, '$ord_buy_date', $ord_total_price, $ord_status)";
mysqli_query($connect, $sql_add_order);
foreach ($q_cart as $value) {
    $prd_quantity = $value['prd_quantity'] - $_SESSION['cart'][$value['prd_id']];
    $prd_id = $value['prd_id'];
}
$s_update_prd = "UPDATE tbl_product SET `prd_quantity`= $prd_quantity WHERE prd_id = $prd_id`";
mysqli_query($connect, $s_update_prd);
?>
<div class="container py-5">
    <h2 class="mb-4">Thông tin thanh toán</h2>
    <?php
    foreach ($query as $value) {
    ?>
        <form>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="fullName" class="form-label">Họ và tên</label>
                    <input type="text" class="form-control" id="fullName" placeholder="Nguyễn Văn A" value="<?= $value['fullname'] ?>">
                </div>
                <div class="col-md-6">
                    <label for="phone" class="form-label">Số điện thoại</label>
                    <input type="tel" class="form-control" id="phone" placeholder="0123456789" value="<?= $value['cus_phone'] ?>">
                </div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Địa chỉ nhận hàng</label>
                <input type="text" class="form-control" id="address" placeholder="123 Đường ABC, Quận XYZ, TP. Hà Nội" value="<?= $value['cus_address'] ?>">
            </div>

            <!--        <div class="mb-3">-->
            <!--            <label for="email" class="form-label">Email (tuỳ chọn)</label>-->
            <!--            <input type="email" class="form-control" id="email" placeholder="example@gmail.com">-->
            <!--        </div>-->
            <!---->
            <!--        <div class="mb-3">-->
            <!--            <label for="note" class="form-label">Ghi chú</label>-->
            <!--            <textarea class="form-control" id="note" rows="3" placeholder="Ghi chú cho người giao hàng..."></textarea>-->
            <!--        </div>-->

            <div class="text-end">
                <button type="submit" name="sbm" class="btn btn-primary">Xác nhận thanh toán</button>
            </div>
        </form>
    <?php
    }
    ?>

</div>

