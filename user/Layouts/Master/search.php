<?php
include_once "header.php";

if(isset($_GET['keyword']) && isset($_GET['search_by'])){
    $keyword = $_GET['keyword'];
    $search_by = $_GET['search_by'];
    switch ($_GET['search_by']) {
        case "Tên sách" : $search_by = "prd_name"; break;
        case "Tác giả" : $search_by = "prd_author"; break;
        case "Mã ISBN" : $search_by = "isbn_code"; break;
    }
}
$sql = "SELECT * FROM tbl_product WHERE $search_by LIKE '%$keyword%'";
$query = mysqli_query($connect, $sql);
$count = mysqli_num_rows($query);



?>

<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <?php
        if ($count == 0){
            ?>

            <div class="alert alert-danger">Không tìm thấy kết quả phù hợp cho từ khóa <strong><?= $keyword ?></strong>!</div>
            <?php
        }
        else{
            echo "<h4>Có $count kết quả tìm kiếm theo từ khóa : <strong>$keyword</strong></h4> <br>";
        }
        ?>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php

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
                                <!-- Product price-->

                            </div>
                        </div>
                        <!-- Product actions-->
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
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
</section>

<?php
include_once "footer.php";
?>