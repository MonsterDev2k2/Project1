<?php
include_once "header.php";
?>
<?php
$customer_id = $_SESSION['cus_username'];
$sql = "SELECT * FROM tbl_order o 
        JOIN tbl_customer c ON c.cus_id = o.customer_id
        WHERE o.recipient_username = '$customer_id'
        ORDER BY o.ord_status ASC, o.ord_buy_date ASC";
$query = mysqli_query($connect, $sql);
?>
<div class="container py-5">
    <h2 class="mb-4">Lịch sử mua hàng</h2>

    <table class="table table-bordered">
        <thead class="table-light">
        <tr>
            <th>Mã đơn hàng</th>
            <th>Ngày mua</th>
            <th>Người nhận</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Chi tiết</th>
        </tr>
        </thead>
        <tbody>
        <!-- Dữ liệu mẫu -->
        <?php
        foreach ($query as $key => $value) {

            ?>
            <tr>
                <td class="td-1"><?= $key +1 ?></td>
                <td class="td-2"><?= $value['ord_buy_date'] ?></td>
                <td class="td-2"><?= $value['recipient_name'] ?></td>
                <td class="td-2"><?= number_format($value['ord_total_price']) ?> đ</td>
                <?php
                switch ($value['ord_status']) {
                    case '1': echo '<td class="td-2" style=" font-weight: bold;">Chưa duyệt</td>'; break;
                    case '2': echo '<td class="td-2" style=" font-weight: bold;">Đã duyệt</td>'; break;
                    case '3': echo '<td class="td-2" style=" font-weight: bold;">Đang giao hàng</td>'; break;
                    case '4': echo '<td class="td-2" style=" font-weight: bold;">Đã giao hàng</td>'; break;
                    case '5': echo '<td class="td-2" style=" font-weight: bold;">Đã nhận hàng</td>'; break;
                    case '6': echo '<td class="td-2" style=" font-weight: bold;">Đã hủy</td>'; break;

                }
                ?>

                <td class="td-2">
                    <a class="btn btn-secondary" href="?pagelayout=order_detail&ord_id=<?= $value['ord_id'] ?>">Xem chi tiết</a>
                </td>
            </tr>
        <?php }
        ?>
        </tbody>
    </table>
</div>

<?php
include_once "footer.php";
?>