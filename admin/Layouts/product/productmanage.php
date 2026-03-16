<?php
// Giải thuật phân trang dữ liệu
// Giới hạn số bản ghi trong 1 trang
$row_per_page = 5;
// Lấy ra tổng só bản ghi trong csdl thuộc bảng product
$total_row = mysqli_num_rows(mysqli_query($connect, "Select * from tbl_product"));
// Khai báo phần page trên URL
if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 1;
}
// Tính số lượng page cần có
$total_page = ceil($total_row / $row_per_page);
// Tìm vị trí bản ghi bắt đầu hiển thị
$start_row = ($page - 1) * $row_per_page;
$sql_page = "SELECT * FROM tbl_product p join tbl_category c on c.cate_id = p.cate_id
    order by prd_id DESC
    LIMIT $start_row, $row_per_page";

?>

<?php
$sql = "SELECT * FROM tbl_product order by prd_id ASC LIMIT $start_row, $row_per_page";
$query = mysqli_query($connect, $sql);
?>


<div id="row-4" class="col-lg-10">
    <p id="text-2"><a style="color: black;" href="index.php"><i class="fa-solid fa-house"></i></a>   /    Quản lý sản phẩm</p>
    <h2>Quản lý sản phẩm</h2>
    <div id="row-5" class="row">
        <div class="col-lg-12">
            <button id="btn-1"><a  href="?pagelayout=addproduct"><i class="fa-solid fa-plus"></i>  Thêm sản phẩm</a></button>
        </div>
        <div class="col-lg-12">
            <table>
                <tbody id="table-1">
                <tr id="td-1">
                    <td class="td-4">ID</td>
                    <td class="td-4">Tên sản phẩm</td>
                    <td class="td-5">Mã sản phẩm</td>
                    <td class="td-5">Trạng thái</td>
                    <td class="td-7">Ảnh sản phẩm</td>
                </tr>
                <?php
                $stt = $start_row + 1;
                while ($item = mysqli_fetch_assoc($query)) {
                    ?>
                    <tr>
                        <td class="td-4"> <?= $stt ?> </td>
                        <td class="td-4"> <?= $item['prd_name'] ?> </td>
                        <td class="td-5"> <?= $item['isbn_code'] ?> </td>
                        <td class="td-5">
                            <?php
                            if($item['prd_quantity'] > 0 && $item['prd_quantity'] <= 5){
                                echo "Sắp hết hàng";}
                            else if($item['prd_quantity'] > 5){
                                echo "Còn hàng";}
                            else {
                                echo "Hết hàng";
                            }
                            ?> </td>
                        <td class="td-7">
                            <img src="uploads/<?= $item['prd_image'] ?>" alt="" style="width: 100px; height: 100px; object-fit: cover;">
                        </td>
                    </tr>
                    <?php
                    $stt++;
                }
                ?>
                </tbody>
            </table>
            <p><hr><br></p>
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    <li class="page-item"><a class="page-link" href="?pagelayout=productmanage&page=<?php $previous = $page; if($page > 1) {$previous -= 1; echo $previous;}else {echo "1";}  ?>">Previous</a></li>
                    <?php
                    for ($i = 1; $i <= $total_page; $i++) {
                    ?>
                    <li class="page-item"><a class="page-link" href="?pagelayout=productmanage&page=<?= $i ?>"><?= $i ?></a></li>
                    <?php } ?>
                    <li class="page-item"><a class="page-link" href="?pagelayout=productmanage&page=<?php $next = $page; if($page < $total_page) {$next += 1; echo $next;}else {echo $total_page;}  ?>">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>