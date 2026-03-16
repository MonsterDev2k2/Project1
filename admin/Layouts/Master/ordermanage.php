<?php
// Giới hạn số bản ghi trên mỗi trang
$row_per_page = 5;

// Lấy tổng số đơn hàng
$total_row = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM tbl_order"));

// Xác định trang hiện tại từ URL
if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 1;
}

// Tổng số trang
$total_page = ceil($total_row / $row_per_page);

// Tính vị trí bắt đầu
$start_row = ($page - 1) * $row_per_page;

// Truy vấn đơn hàng có phân trang
$sql = "SELECT * FROM tbl_order o 
        JOIN tbl_customer c ON c.cus_id = o.customer_id 
        ORDER BY o.ord_status ASC, o.ord_buy_date ASC 
        LIMIT $start_row, $row_per_page";
$query = mysqli_query($connect, $sql);
?>

<div id="row-4" class="col-lg-10">
    <p id="text-2">
        <a style="color: black;" href="index.php"><i class="fa-solid fa-house"></i></a> / Quản lý đơn hàng
    </p>
    <h2>Quản lý đơn hàng</h2>
    <div id="row-5" class="row">
        <div class="col-lg-12">
            <!-- Nút thêm đơn hàng nếu cần -->
            <!-- <button id="btn-1"><a href="#"><i class="fa-solid fa-plus"></i> Thêm đơn hàng</a></button> -->
        </div>
        <div class="col-lg-12">
            <table>
                <tbody id="table-1">
                <tr id="td-1">
                    <td class="td-1">Mã đơn</td>
                    <td class="td-2">Ngày mua</td>
                    <td class="td-2">Người nhận</td>
                    <td class="td-2">Tổng tiền</td>
                    <td class="td-2">Trạng thái</td>
                    <td class="td-2">Hành động</td>
                </tr>
                <?php
                $stt = $start_row + 1;
                while ($value = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td class="td-1"><?= $stt ?></td>
                        <td class="td-2"><?= $value['ord_buy_date'] ?></td>
                        <td class="td-2"><?= $value['fullname'] ?></td>
                        <td class="td-2"><?= number_format($value['ord_total_price']) ?> đ</td>
                        <?php
                        switch ($value['ord_status']) {
                            case '1': echo '<td class="td-2" style="font-weight: bold;">Chưa duyệt</td>'; break;
                            case '2': echo '<td class="td-2" style="font-weight: bold;">Đã duyệt</td>'; break;
                            case '3': echo '<td class="td-2" style="font-weight: bold;">Đang giao hàng</td>'; break;
                            case '4': echo '<td class="td-2" style="font-weight: bold;">Đã giao hàng</td>'; break;
                            case '5': echo '<td class="td-2" style="font-weight: bold;">Đã nhận hàng</td>'; break;
                            case '6': echo '<td class="td-2" style="font-weight: bold;">Đã hủy</td>'; break;
                        }
                        ?>
                        <td class="td-2">
                            <a class="btn btn-secondary" href="?pagelayout=orderdetail&ord_id=<?= $value['ord_id'] ?>">Xem chi tiết</a>
                        </td>
                    </tr>
                    <?php
                    $stt++;
                }
                ?>
                </tbody>
            </table>

            <p><hr><br></p>

            <!-- Phân trang -->
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    <li class="page-item">
                        <a class="page-link" href="?pagelayout=ordermanage&page=<?php $prev = $page - 1; echo ($prev > 0) ? $prev : 1; ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $total_page; $i++) { ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?pagelayout=ordermanage&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php } ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagelayout=ordermanage&page=<?php $next = $page + 1; echo ($next <= $total_page) ? $next : $total_page; ?>">Next</a>
                    </li>
                </ul>
            </nav>

        </div>
    </div>
</div>
