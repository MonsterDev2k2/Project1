<?php
include_once "header.php";
?>
<?php
$ord_id = $_GET['ord_id'];
$sql = "SELECT * FROM tbl_order_detail od 
        JOIN tbl_order o ON od.ord_id = o.ord_id
        JOIN tbl_product p ON p.prd_id = od.prd_id
        WHERE  od.ord_id = $ord_id";
$query = mysqli_query($connect, $sql);
$row = mysqli_fetch_array($query);
?>
<div class="container py-5">
    <h2 class="mb-4">Chi tiết đơn hàng</h2>

    <div class="mb-4">
        <strong>Người nhận:</strong> <?= $row['recipient_name'] ?><br>
        <strong>Số điện thoại:</strong> <span><?= $row['recipient_phone'] ?></span><br>
        <strong>Địa chỉ giao hàng:</strong> <?= $row['recipient_address'] ?> <br>
        <div class="row">
            <div class="col-lg-4">
                <strong>Trạng thái:</strong>
                <?php if($row['ord_status'] == 1) { ?>
                    <p class="alert alert-secondary text-center">Chờ xác nhận</p>
                <?php }elseif($row['ord_status'] == 2) { ?>
                    <p class="alert alert-secondary text-center">Đang giao</p>
                <?php }elseif($row['ord_status'] == 3) { ?>
                    <p class="alert alert-secondary text-center">Đã giao</p>
                <?php }elseif($row['ord_status'] == 4) { ?>
                    <p class="alert alert-success text-center">Chờ nhận hàng</p>
                <?php }elseif($row['ord_status'] == 5) { ?>
                    <p class="alert alert-secondary text-center">Đã nhận hàng</p>
                <?php }else { ?>
                    <p class="alert alert-danger text-center">Đơn hàng đã hủy</p>
                <?php } ?>
            </div>
        </div>

    </div>

    <table class="table table-bordered">
        <thead class="table-light">
        <tr id="td-1">
            <td class="td-1">ID</td>
            <td class="td-2" style="width: 350px">Tên sản phẩm</td>
            <td class="td-2">Ảnh sản phẩm</td>
            <td class="td-2">Số lượng</td>
            <td class="td-2">Đơn giá</td>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach ($query as $key => $value) {
            ?>
            <tr>
                <td class="td-1"><?= $key + 1 ?></td>
                <td class="td-2"><?= $value['prd_name'] ?></td>
                <td class="td-2"><img src="uploads/<?= $value['prd_image'] ?>" width="60" alt=""></td>
                <td class="td-2"><?= $value['ord_detail_amount'] ?></td>
                <td class="td-2"><?= number_format($value['ord_detail_price']) ?> đ</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="text-end">
        <h5>Tổng cộng: <strong><?= number_format($value['ord_total_price']) ?> đ</strong></h5>
    </div>

    <div class="row">
        <div class="col-lg-3">
            <?php if($row['ord_status'] == 1) { ?>
                <a href="Layouts/Master/xuli.php?ord_id=<?= $row['ord_id'] ?>&ord_status=6" class="btn btn-secondary">Hủy đơn hàng</a>
            <?php }elseif($row['ord_status'] == 2) { ?>
            <?php }elseif($row['ord_status'] == 3) { ?>
            <?php }elseif($row['ord_status'] == 4) { ?>
                <a href="Layouts/Master/xuli.php?ord_id=<?= $row['ord_id'] ?>&ord_status=5" class="btn btn-secondary">Đã nhận hàng</a>
            <?php }elseif($row['ord_status'] == 5) { ?>
                <p class="alert alert-secondary">Đã nhận hàng</p>
            <?php }else { ?>
                <p class="alert alert-danger">Đơn hàng đã hủy</p>
            <?php } ?>
        </div>
    </div>
</div>



<?php
include_once "footer.php";
?>