<!-- Header-->
<?php
include_once ('header.php');
$sql = "SELECT * FROM tbl_product ";
$query = mysqli_query($connect, $sql);
?>
<!-- Banner       -->
<div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="img/banner.jpg" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="img/banner2.jpg" class="d-block w-100" alt="...">
        </div>
        <div class="carousel-item">
            <img src="img/banner3.jpg" class="d-block w-100" alt="...">
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
<!-- Section-1  -->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="categories-title">
            <h3 CLASS="text-center">SÁCH MỚI</h3>
        </div>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php
            $sql_new = "SELECT * FROM tbl_product ORDER BY RAND() LIMIT 4;";
            $query_new = mysqli_query($connect, $sql_new);
            while ($item = mysqli_fetch_array($query_new)) {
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
</section>

<!-- Section-2  -->
<section class="py-5">
    <img src="img/banner4.jpg" class="img-fluid" alt="...">
    <div class="container px-4 px-lg-5 mt-5">
        <img src="" alt="">
        <div class="categories-title">
            <h3 CLASS="text-center">SÁCH VĂN HỌC</h3>
        </div>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php
            $sql_new = "SELECT * FROM tbl_product AS subquery WHERE cate_id = 1 ORDER BY RAND() LIMIT 4;";
            $query_new = mysqli_query($connect, $sql_new);
            while ($item = mysqli_fetch_array($query_new)) {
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
</section>

<!-- Section-3  -->
<section class="py-5">
    <img src="img/banner5.jpg" class="img-fluid" alt="...">
    <div class="container px-4 px-lg-5 mt-5">
        <img src="" alt="">
        <div class="categories-title">
            <h3 CLASS="text-center">SÁCH THIẾU NHI</h3>
        </div>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php
            $sql_new = "SELECT * FROM tbl_product AS subquery WHERE cate_id = 2 ORDER BY RAND() LIMIT 4;";
            $query_new = mysqli_query($connect, $sql_new);
            while ($item = mysqli_fetch_array($query_new)) {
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
</section>

<!-- Section-4  -->
<section class="py-5">
    <img src="img/banner6.jpg" class="img-fluid" alt="...">
    <div class="container px-4 px-lg-5 mt-5">
        <img src="" alt="">
        <div class="categories-title">
            <h3 CLASS="text-center">SÁCH KHOA HỌC</h3>
        </div>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php
            $sql_new = "SELECT * FROM tbl_product AS subquery WHERE cate_id = 3 ORDER BY RAND() LIMIT 4;";
            $query_new = mysqli_query($connect, $sql_new);
            while ($item = mysqli_fetch_array($query_new)) {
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
</section>

<?php
include_once ('footer.php');
?>