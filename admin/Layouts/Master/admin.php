<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <section id="section-1">
        <div class="row">
            <div id="row-1" class="col-lg-11">
                <h3>
                    <span id="text-1">BOOK</span>
                    <span>SHOP</span>
                </h3>
            </div>
            <div id="row-2" class="col-lg-1">

                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="true">
                        <i class="fa-regular fa-user"></i> <?= $_SESSION['username'] ?>
                    </a>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="#"><i class="fa-regular fa-user"></i>  Hồ sơ</a></li>
                      <li><a class="dropdown-item" href="Layouts/Master/logout.php"><i class="fa fa-times-circle"></i>  Đăng xuất</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <section id="section-2">
        <div class="row g-0">
            <div id="row-3" class="col-lg-2">
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                </form>
                <p><hr></p>
                <ul class="list-group">
                    <li class="list-group-item <?php if (!isset($_GET['pagelayout'])){echo "active";} ?> "><a style="<?php if (!isset($_GET['pagelayout'])){echo "color: white;";} ?>" href="index.php"><i class="fa-solid fa-gauge"></i>  Dashboard</a></li>
                    <li class="list-group-item <?php if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'usermanage'){echo "active";}} ?> "><a style="<?php if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'usermanage'){echo "color: white;";}} ?>" href="?pagelayout=usermanage"><i class="fa-regular fa-user"></i>  Quản lí thành viên</a></li>
                    <li class="list-group-item <?php if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'catemanage'){echo "active";}} ?>"><a style="<?php if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'catemanage'){echo "color: white;";}} ?>" href="?pagelayout=catemanage"><i class="fa-solid fa-folder-closed"></i>  Quản lí danh mục</a></li>
                    <li class="list-group-item <?php if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'productmanage'){echo "active";}} ?>"><a style="<?php if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'productmanage'){echo "color: white;";}} ?>" href="?pagelayout=productmanage"><i class="fa-regular fa-bag-shopping"></i>  Quản lí sản phẩm</a></li>
<!--                    <li class="list-group-item --><?php //if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'commentmanage'){echo "active";}} ?><!--"><a style="--><?php //if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'commentmanage'){echo "color: white;";}} ?><!--" href="?pagelayout=commentmanage"><i class="fa-regular fa-comments"></i>  Quản lí bình luận</a></li>-->
<!--                    <li class="list-group-item --><?php //if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'adsmanage'){echo "active";}} ?><!--"><a style="--><?php //if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'adsmanage'){echo "color: white;";}} ?><!--" href="?pagelayout=adsmanage"><i class="fa-regular fa-lightbulb"></i>  Quản lí quảng cáo</a></li>-->
                    <li class="list-group-item <?php if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'ordermanage'){echo "active";}} ?>"><a style="<?php if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'ordermanage'){echo "color: white;";}} ?>" href="?pagelayout=ordermanage"><i class="fa-regular fa-lightbulb"></i>  Quản lí đơn hàng</a></li>
<!--                    <li class="list-group-item --><?php //if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'setting'){echo "active";}} ?><!--"><a style="--><?php //if (isset($_GET['pagelayout'])){if($_GET['pagelayout'] == 'setting'){echo "color: white;";}} ?><!--" href="?pagelayout=setting"><i class="fa-solid fa-gear"></i>  Cấu hình</a></li>-->
                  </ul>
            </div>
<!--            Master page layout-->
            <?php
            if (isset($_GET['pagelayout'])) {
                switch ($_GET['pagelayout']) {
                    case 'catemanage' : include_once('Layouts/categories/catemanage.php'); break;
                    case 'addcate' : include_once('Layouts/categories/addcate.php'); break;
                    case 'updatecate' : include_once('Layouts/categories/updatecate.php'); break;
                    case 'deletecate' : include_once('Layouts/categories/deletecate.php'); break;
                    case 'addproduct': include_once('Layouts/product/addproduct.php'); break;
                    case 'productmanage': include_once('Layouts/product/productmanage.php'); break;
                    case 'usermanage': include_once('Layouts/user/usermanage.php'); break;
                    case 'adduser': include_once('Layouts/user/adduser.php'); break;
                    case 'commentmanage': include_once('Layouts/comment/commentmanage.php'); break;
                    case 'adsmanage': include_once('Layouts/ads/adsmanage.php'); break;
                    case 'setting': include_once('Layouts/settings/setting.php'); break;
                    case 'ordermanage': include_once('Layouts/Master/ordermanage.php'); break;
                    case 'orderdetail': include_once('Layouts/Master/order_detail.php'); break;
                }
            }else {
                include_once('Layouts/Master/dashboard.php');
            }

            ?>
        </div>
    </section>

    <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="css/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>
<!--lag vai~~~~~~~~~~~~~~~~-->