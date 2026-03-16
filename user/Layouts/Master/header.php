<?php
$sql_cate = "SELECT * FROM tbl_category";
$query_cate = mysqli_query($connect, $sql_cate);
?>
<section id="section-header-1">
    <div class="container">
        <div class="row">
            <div id="info-header" class="col-lg-3">
                <div class="row">
                    <div class="col-lg-6">
                        lminhhoang2401@gmail.com
                    </div>
                    <div class="col-lg-6">
                        0987654321
                    </div>
                </div>
            </div>
            <div class="col-lg-6"></div>
            <div id="Social-header" class="col-lg-2">
                <div class="row">
                    <div class="col-lg-4">
                        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                    <div class="col-lg-4">
                        <a href="#"><i class="fa-brands fa-google-plus-g"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="section-header-2">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div id="header-2" class="container px-4 px-lg-6">

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <form id="search-box" action="" class="d-flex" role="search" method="get">
                    <input type="hidden" name="pagelayout" value="search">
                    <input class="form-control me-2" name="keyword" type="search" placeholder="Nhập thông tin sách" aria-label="Search" required>
                    <select id="searchkey" name="search_by">
                        <option value="prd_name">Tên sách</option>
                        <option value="prd_author">Tác giả</option>
                        <option value="isbn_code">Mã ISBN</option>
                    </select>
                    <button class="btn btn-outline-dark" type="submit">Search</button>
                </form>
                <a class="navbar-brand position-absolute start-50 translate-middle-x" href="index.php"><img src="img/homepage.png" alt="" width="120px" height="120px"></a>
                <div class="ms-auto">
                    <form id="cart" class="d-flex align-items-center" style="gap: 30px; padding: 0.5rem;">
                        <?php
                        if (isset($_SESSION['cus_username'])) {
                        ?>
                            <div class="dropdown">
                                <a class="dropdown-toggle btn btn-outline-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="true">
                                    <i class="fa-regular fa-user"></i> <?= $_SESSION['cus_username'] ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="?pagelayout=account_info"><i class="fa-regular fa-user"></i>  Tài khoản</a></li>
                                    <li><a class="dropdown-item" href="?pagelayout=order_history"><i class="fa-solid fa-clock-rotate-left"></i>  Lịch sử mua</a></li>
                                    <li><a class="dropdown-item" href="Layouts/Master/logout.php"><i class="fa fa-times-circle"></i>  Đăng xuất</a></li>
                                </ul>
                            </div>
                        <?php
                        }else {
                        ?>
                        <a href="?pagelayout=login" class="btn btn-outline-dark">Đăng nhập</a>
                        <a href="?pagelayout=register" class="btn btn-outline-dark">Đăng ký</a>
                        <?php
                        }
                        ?>
                        <a href="?pagelayout=cart" class="btn btn-outline-dark">
                            <i class="bi-cart-fill me-1"></i>
                            Giỏ hàng
                        </a>


                    </form>
                </div>

            </div>
        </div>
    </nav>
</section>
<hr class="divider">
<section  id="section-header-3">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container px-4 px-lg-6">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4" style="gap: 30px;">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Danh mục sản phẩm</a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li></li>
                            <li><a class="dropdown-item" href="?pagelayout=allproducts">Tất cả sản phẩm</a></li>
                            <li><hr class="dropdown-divider" /></li>
                            <?php

                            while ($item_cate = mysqli_fetch_array($query_cate)) {
//                            if ($item_cate['cate_name'] == 'Văn học') {
                            ?>
<!--                                <li class="dropdown-submenu position-relatives">-->
<!--                                    <a class="dropdown-item d-flex justify-content-between align-items-center" href="?pagelayout=categories&cate_id=--><?php //= $item_cate['cate_id'] ?><!--">Sách --><?php //= $item_cate['cate_name'] ?><!-- <i class="fa-solid fa-angle-right"></i></a>-->
<!--                                    <ul class="dropdown-menu">-->
<!--                                        <li><a class="dropdown-item" href="#">Văn học Việt Nam</a></li>-->
<!--                                        <li><a class="dropdown-item" href="#">Văn học nước ngoài</a></li>-->
<!--                                        <li><a class="dropdown-item" href="#">Lịch sử - Truyền thống</a></li>-->
<!--                                    </ul>-->
<!--                                </li>-->
<!--                                --><?php
//                            } else {
//                                ?>
                            <li><a class="dropdown-item" href="?pagelayout=categories&cate_id=<?= $item_cate['cate_id'] ?>">Sách <?= $item_cate['cate_name'] ?></a></li>
                            <?php
//                                }
                            }
                            ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?php if (isset($_SESSION['cus_username'])) {?>
                        ?pagelayout=order_history
                        <?php }else { ?>
                        ?pagelayout=login
                        <?php } ?>
                        ">Lịch sử mua hàng</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="
                        <?php if (isset($_SESSION['cus_username'])) {?>
                        ?pagelayout=account_info
                        <?php }else { ?>
                        ?pagelayout=login
                        <?php } ?>">
                            Tài khoản
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</section>
<hr class="divider">