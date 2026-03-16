<?php
$ord_id = $_GET['ord_id'];
$sql = "SELECT * FROM tbl_order_detail od 
        JOIN tbl_order o ON od.ord_id = o.ord_id
        JOIN tbl_product p ON p.prd_id = od.prd_id
        WHERE  od.ord_id = $ord_id";
$query = mysqli_query($connect, $sql);
$row = mysqli_fetch_array($query);
?>
<div id="row-4" class="col-lg-10">
    <p id="text-2">
        <a style="color: black;" href="#"><i class="fa-solid fa-house"></i></a> /
        <a style="color: black;" href="#">Quản lý đơn hàng</a> / Chi tiết đơn hàng
    </p>
    <h2>Chi tiết đơn hàng</h2>

    <div id="row-5" class="row">
        <div class="col-lg-12">
            <p>
                Người nhận: <?= $row['recipient_name'] ?> <br>
                Số điện thoại: <?= $row['recipient_address'] ?> <br>
                Địa chỉ: <?= $row['recipient_phone'] ?> <br>
            </p>
        </div>
        <div class="col-lg-12">
            <table>
                <tbody id="table-1">
                <tr id="td-1">
                    <td class="td-1">ID</td>
                    <td class="td-2">Tên sản phẩm</td>
                    <td class="td-2">Ảnh sản phẩm</td>
                    <td class="td-2">Số lượng</td>
                    <td class="td-2">Đơn giá</td>
                    <td class="td-2"></td>
                </tr>

                <!-- Dữ liệu sản phẩm mẫu -->
                <?php
                foreach ($query as $key => $value) {
                ?>
                    <tr>
                        <td class="td-1"><?= $key + 1 ?></td>
                        <td class="td-2"><?= $value['prd_name'] ?></td>
                        <td class="td-2"><img src="uploads/<?= $value['prd_image'] ?>" width="60" alt=""></td>
                        <td class="td-2"><?= $value['ord_detail_amount'] ?></td>
                        <td class="td-2"><?= number_format($value['ord_detail_price']) ?> đ</td>
                        <td class="td-2"></td>
                    </tr>
                <?php } ?>



                <!-- Hàng tổng cộng -->
                <tr style="font-weight: bold;">
                    <td colspan="5" class="td-2" style="text-align: center;">Tổng tiền:</td>
                    <td class="td-2"><?= number_format($value['ord_total_price']) ?> đ</td>
                </tr>
                </tbody>
            </table>

            <br><hr><br>

            <div class="row">
                <div class="col-lg-6">
                    <?php if($row['ord_status'] == 1) { ?>
                        <a href="Layouts/Master/xuli.php?ord_id=<?= $row['ord_id'] ?>&ord_status=2" class="btn btn-secondary">Xác nhận đơn hàng</a>
                        <a href="Layouts/Master/xuli.php?ord_id=<?= $row['ord_id'] ?>&ord_status=6" class="btn btn-warning">Hủy đơn hàng</a>
                    <?php }elseif($row['ord_status'] == 2) { ?>
                        <a href=Layouts/Master/xuli.php?ord_id=<?= $row['ord_id'] ?>&ord_status=3 class="btn btn-secondary">Đang giao</a>
                    <?php }elseif($row['ord_status'] == 3) { ?>
                        <a href="Layouts/Master/xuli.php?ord_id=<?= $row['ord_id'] ?>&ord_status=4" class="btn btn-secondary">Đã giao</a>
                    <?php }elseif($row['ord_status'] == 4) { ?>
                        <p class="alert alert-success">Chờ nhận hàng</p>
                    <?php }elseif($row['ord_status'] == 5) { ?>
                        <p class="alert alert-secondary">Đã nhận hàng</p>
                    <?php }else { ?>
                        <p class="alert alert-danger">Đơn hàng đã hủy</p>
                    <?php } ?>
                </div>


            </div>

        </div>
    </div>
</div>
