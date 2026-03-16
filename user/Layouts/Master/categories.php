<?php
if (isset($_GET['cate_id'])) {
    $cate_id = $_GET['cate_id'];
}
$row_per_page = 8;
$total_row = mysqli_num_rows(mysqli_query($connect, "SELECT * FROM `tbl_product` WHERE cate_id = $cate_id"));
if (isset($_GET['page'])) {
    $page = $_GET['page'];
}else {
    $page = 1;
}
$total_page = ceil($total_row / $row_per_page);
$start = ($page - 1) * $row_per_page;
?>

<?php
include_once "header.php";
include_once "banner.php";
// Lấy ID danh mục từ URL



// Truy vấn tên danh mục
$cate_query = "SELECT cate_name FROM tbl_category WHERE cate_id = $cate_id";
$cate_result = mysqli_query($connect, $cate_query);
?>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php
            $sql = "SELECT * FROM tbl_product WHERE cate_id = $cate_id ORDER BY prd_id ASC LIMIT $start, $row_per_page";
            $query = mysqli_query($connect, $sql);
            while ($item = mysqli_fetch_array($query)) {
                ?>
                <div class="col mb-5">
                    <div id="prd_box" class="card h-100">
                        <!-- Product image-->
                        <a href="?pagelayout=product&id=<?= $item['prd_id']; ?>"><img class="book-cover card-img-top" src="uploads/<?= $item['prd_image']; ?>" alt="..."/></a>
                        <!-- Product details-->
                        <div class="card-body p-4">
                            <div class="text-center">
                                <!-- Product name-->
                                <h6 class="fw-bolder"><?= $item['prd_name']; ?></h6>
                            </div>
                        </div>
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
                                <!-- Product price -->
                                <div class="mb-2 fw-bold"><?= number_format($item['prd_price'], 0, ',', '.') ?>₫</div>
                                <?php
                                if($item['prd_quantity'] == 0){
                                    ?>
                                    <a class="btn btn-outline-danger mt-auto" >Đã hết hàng</a>
                                    <?php
                                }else {
                                    ?>
                                    <a class="btn btn-outline-dark mt-auto" href="?pagelayout=product&id=<?= $item['prd_id']; ?>">Chi tiết sản phẩm</a>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
    <div class="col mb-5">
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <li class="page-item"><a class="page-link" style="color: black;" href="?pagelayout=categories&cate_id=<?= $cate_id ?>&page=<?php $previous = $page; if($page > 1) {$previous -= 1; echo $previous;}else {echo "1";}  ?>">Previous</a></li>
                <?php
                for ($i = 1; $i <= $total_page; $i++) {
                    ?>
                    <li class="page-item"><a class="page-link" style="color: black;" href="?pagelayout=categories&cate_id=<?= $cate_id ?>&page=<?= $i ?>"><?= $i ?></a></li>
                    <?php
                }
                ?>
                <li class="page-item"><a class="page-link" style="color: black;" href="?pagelayout=categories&cate_id=<?= $cate_id ?>&page=<?php $next = $page; if($page < $total_page) {$next += 1; echo $next;}else {echo $total_page;}  ?>">Next</a></li>
            </ul>
        </nav>
    </div>
</section>


<?php
include_once "footer.php";
?>