<?php
// Giới hạn số bản ghi mỗi trang
$row_per_page = 5;

// Lấy tổng số bản ghi từ bảng user
$total_row = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM tbl_user"));

// Xác định trang hiện tại từ URL
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Tính tổng số trang
$total_page = ceil($total_row / $row_per_page);

// Tính vị trí bắt đầu truy vấn
$start_row = ($page - 1) * $row_per_page;

// Truy vấn dữ liệu user có phân trang
$sql = "SELECT * FROM tbl_user ORDER BY user_id ASC LIMIT $start_row, $row_per_page";
$query = mysqli_query($connect, $sql);
?>

<div id="row-4" class="col-lg-10">
    <p id="text-2">
        <a style="color: black;" href="index.php"><i class="fa-solid fa-house"></i></a> / Quản lý thành viên
    </p>
    <h2>Quản lý thành viên</h2>
    <div id="row-5" class="row">
        <div class="col-lg-12">
            <button id="btn-1">
                <a href="?pagelayout=adduser"><i class="fa-solid fa-plus"></i> Thêm thành viên</a>
            </button>
        </div>
        <div class="col-lg-12">
            <table>
                <tbody id="table-1">
                <tr id="td-1">
                    <td class="td-4">ID</td>
                    <td class="td-4">Tài khoản</td>
                    <td class="td-5">Mật khẩu</td>
                    <td class="td-5">Tên người dùng</td>
                    <td class="td-5">Vai trò</td>
                </tr>
                <?php
                $stt = $start_row + 1;
                while ($item = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td class="td-4"><?= $stt ?></td>
                        <td class="td-4"><?= $item['username'] ?></td>
                        <td class="td-5"><?= $item['userpass'] ?></td>
                        <td class="td-5"><?= $item['fullname'] ?></td>
                        <td class="td-5"><?php switch ($item['user_level']){
                                case 1 : echo "Quản trị viên"; break;
                                case 2 : echo "Tác giả"; break;
                                case 3 : echo "Biên tập viên"; break;
                                case 4 : echo "Nhân viên"; break;
                            } ?></td>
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
                        <a class="page-link" href="?pagelayout=usermanage&page=<?= ($page > 1) ? $page - 1 : 1 ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $total_page; $i++) { ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?pagelayout=usermanage&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php } ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagelayout=usermanage&page=<?= ($page < $total_page) ? $page + 1 : $total_page ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
