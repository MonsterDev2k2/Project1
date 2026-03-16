<?php
// Giới hạn số bản ghi mỗi trang
$row_per_page = 5;

// Tổng số bản ghi trong bảng category
$total_row = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM tbl_category"));

// Xác định trang hiện tại từ URL
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Tính tổng số trang
$total_page = ceil($total_row / $row_per_page);

// Vị trí bắt đầu truy vấn
$start_row = ($page - 1) * $row_per_page;

// Truy vấn danh mục có phân trang
$sql = "SELECT * FROM tbl_category ORDER BY cate_id ASC LIMIT $start_row, $row_per_page";
$query = mysqli_query($connect, $sql);
?>

<div id="row-4" class="col-lg-10">
    <p id="text-2">
        <a style="color: black;" href="index.php"><i class="fa-solid fa-house"></i></a> / Quản lý danh mục
    </p>
    <h2>Quản lý danh mục</h2>
    <div id="row-5" class="row">
        <div class="col-lg-12">
            <button id="btn-1"><a href="?pagelayout=addcate"><i class="fa-solid fa-plus"></i> Thêm danh mục</a></button>
        </div>
        <div class="col-lg-12">
            <table>
                <tbody id="table-1">
                <tr id="td-1">
                    <td class="td-1">ID</td>
                    <td class="td-2">Tên danh mục</td>
                    <td class="td-2">Hành động</td>
                </tr>
                <?php
                $stt = $start_row + 1;
                while ($item = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td class="td-1"><?= $stt ?></td>
                        <td class="td-2"><?= $item['cate_name'] ?></td>
                        <td class="td-2">
                            <a href="?pagelayout=updatecate&cate_id=<?= $item['cate_id'] ?>"><i class="fa fa-pencil-square" style="font-size:36px;color:blue"></i></a>
                            <a href="?pagelayout=deletecate&cate_id=<?= $item['cate_id'] ?>"><i class="fa fa-times-circle" style="font-size:36px;color:red"></i></a>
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
                <ul class="pagination justify-content-center" style="color: white;">
                    <li class="page-item">
                        <a class="page-link" href="?pagelayout=catemanage&page=<?= ($page > 1) ? $page - 1 : 1 ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $total_page; $i++) { ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?pagelayout=catemanage&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php } ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagelayout=catemanage&page=<?= ($page < $total_page) ? $page + 1 : $total_page ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
