<?php
include_once ('header.php');
?>
<!-- File: Layouts/Master/cart.php -->
<div class="container py-5">
    <h2 class="mb-4">Giỏ hàng của bạn</h2>
    <?php
    if (isset($_SESSION['cart'])) {
        if (isset($_POST['sbm'])){
            foreach ($_POST['qtt'] as $key => $value) {
                $_SESSION['cart'][$key] = $value;
            }
        }
    $cart_item = array();
    foreach ($_SESSION['cart'] as $key => $value) {
        $cart_item[] = intval($key);
    }
    $str_item = implode(',', $cart_item);
    $s_cart = "SELECT * from tbl_product where prd_id in ($str_item)";
    $q_cart = mysqli_query($connect, $s_cart);
    $_SESSION['q_cart'] = $q_cart;
//        echo "<pre>DEBUG SQL: $s_cart</pre>";
//        echo '<pre>';
//        print_r($cart_item);
//        echo '</pre>';
//        echo '<pre>';
//        print_r($_SESSION['cart']);
//        echo '</pre>';
//        echo '<pre>';
//        print_r($value);
//        echo '</pre>';
    ?>
        <form action="" method="post">
            <table class="table table-bordered" style="text-align: center">
                <thead class="table-light">
                <tr>
                    <th style="width: 350px">Sản phẩm</th>
                    <th>Hình ảnh</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                    <th>Hành động</th>
                </tr>
                </thead>
                <tbody>
                <!-- Demo sản phẩm trong giỏ hàng -->
                <?php
                $price = 0;
                $total_price = 0;
                foreach ($q_cart as $key => $value) {
                    $price = $_SESSION['cart'][$value['prd_id']]* $value['prd_price'];
                    $total_price += $price;
                    $_SESSION['total_price'] = $total_price;
                    ?>
                    <tr>
                        <td style="text-align: left"><?= $value['prd_name'] ?></td>
                        <td><img src="uploads/<?= $value['prd_image'] ?>" alt="Sách A" style="width: 80px;"></td>
                        <td><?= number_format($value['prd_price']) ?>đ</td>
                        <td style="display: flex; justify-content: center;"><input  type="number" name="qtt[<?= $value['prd_id'] ?>]" value="<?= $_SESSION['cart'][$value['prd_id']] ?>" min="1" max="<?= $value['prd_quantity'] ?>" class="form-control" style="width: 80px;"></td>
                        <td><?= number_format($price) ?>đ</td>
                        <td><a href="Layouts/Master/delete_cart.php?prd_id=<?= $value['prd_id'] ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash" ></i> Xóa</a></td>
                    </tr>
                <?php }

                ?>
                <!-- Lặp thêm sản phẩm nếu có -->

                </tbody>
            </table>
            <div class="text-end">
                <h5>Tổng cộng: <strong><?= number_format($total_price) ?>đ</strong></h5>
                <button class="btn btn-success" type="submit" name="sbm">Cập nhật</button>
            </div>
        </form>
    <?php
    // Lấy thông tin khách hàng
    if (isset($_POST['checkout'])) {
        if(isset($_SESSION['cus_username'])){
            $cus_username = $_SESSION['cus_username'];
            $sql = "SELECT * FROM tbl_customer WHERE cus_username = '$cus_username'";
            $query = mysqli_query($connect, $sql);
            foreach ($query as $value) {
                $customer_id = $value['cus_id'];
            }

            // Thêm đơn hàng
            $staff_id = 1;
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $ord_buy_date = date("Y-m-d H:i:s");
            $ord_total_price = $_SESSION['total_price'];
            $ord_status = 1;
            $recipient_name = $_POST['recipient_name'];
            $recipient_phone = $_POST['recipient_phone'];
            $recipient_address = $_POST['recipient_address'];
            $recipient_username = $_SESSION['cus_username'];
            $sql_add_order = "INSERT INTO tbl_order (`customer_id`,`staff_id`,`ord_buy_date`,`ord_total_price`,
                       `ord_status`, `recipient_name`, `recipient_phone`, `recipient_address`, `recipient_username`) 
                      VALUES ($customer_id, $staff_id, '$ord_buy_date', $ord_total_price, $ord_status,
                              '$recipient_name', '$recipient_phone', '$recipient_address', '$recipient_username')";
            mysqli_query($connect, $sql_add_order);

            // Trừ hàng tồn kho
            foreach ($q_cart as $value) {
                $prd_quantity = $value['prd_quantity'] - $_SESSION['cart'][$value['prd_id']];
                $prd_id = $value['prd_id'];
                $s_update_prd = "UPDATE tbl_product SET `prd_quantity`= $prd_quantity WHERE prd_id = $prd_id";
                mysqli_query($connect, $s_update_prd);
            }
            $s_find_ord = "SELECT MAX(ord_id) AS 'max_id' FROM tbl_order WHERE customer_id = $customer_id";
            $q_find_ord = mysqli_query($connect, $s_find_ord);
            foreach ($q_find_ord as $value) {
                $ord_id = $value['max_id'];
            }
            foreach ($q_cart as $value) {
                $prd_id = $value['prd_id'];
                $ord_detail_price = $value['prd_price'];
                $ord_detail_amount = $_SESSION['cart'][$prd_id];

                $s_add_od = "INSERT INTO tbl_order_detail (`prd_id`,`ord_id`, `ord_detail_price`, `ord_detail_amount`)
                 VALUES ($prd_id, $ord_id, $ord_detail_price, $ord_detail_amount)";
                mysqli_query($connect, $s_add_od);
            }
            unset($_SESSION['cart']);
            header('location: index.php?pagelayout=success');
        }else {
            header('location: index.php?pagelayout=login');
        }

    }
    ?>
    <div class="container py-5">
        <h2 class="mb-4">Thông tin thanh toán</h2>
            <form method="post">
                <?php
                if (isset($_SESSION['cus_username'])) {
                    $cus_username = $_SESSION['cus_username'];
                    $sql_cus = "SELECT * FROM tbl_customer WHERE cus_username = '$cus_username'";
                    $query_cus = mysqli_query($connect, $sql_cus);
                    $row_cus = mysqli_fetch_array($query_cus);
                    ?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="fullName" class="form-label">Họ và tên</label>
                            <input type="text" class="form-control" name="recipient_name" placeholder="" value="<?= $row_cus['fullname'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Số điện thoại</label>
                            <input type="tel" class="form-control" name="recipient_phone" placeholder="" value="<?= $row_cus['cus_phone'] ?>"" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Địa chỉ nhận hàng</label>
                        <input type="text" class="form-control" name="recipient_address" placeholder="" value="<?= $row_cus['cus_address'] ?>"" required>
                    </div>
                <?php
                }else {
                ?>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="fullName" class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" name="recipient_name" placeholder="Nguyễn Văn A" value="" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Số điện thoại</label>
                        <input type="tel" class="form-control" name="recipient_phone" placeholder="0123456789" value="" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Địa chỉ nhận hàng</label>
                    <input type="text" class="form-control" name="recipient_address" placeholder="Hà Nội" value=""" required>
                </div>
                <?php } ?>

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
                    <button type="submit" name="checkout" class="btn btn-primary">Xác nhận thanh toán</button>
                </div>
            </form>

    <?php
    }else {
    ?>
        <div class="alert alert-danger">Chưa có sản phẩm nào trong giỏ hàng!</div>
    <?php
    }
    ?>
</div>



    </div>



<?php
include_once ('footer.php');
?>