<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vùng làm việc php tromg HTML</title>
    <style>
        body {
            background: <?php ?>;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="<?php ?>">
<div class="container">
    <div class="row">
        <div class="col-lg-4">Client
            <div class="list-group">
                <a href="?page=home" class="list-group-item list-group-item-action <?php if(($_GET['page'] == 'home')){echo "active";}?>" aria-current="true">Trang Chủ</a>
                <a href="?page=about" class="list-group-item list-group-item-action <?php if(($_GET['page'] == 'about')){echo "active";}?>">About Us</a>
                <a href="?page=cart" class="list-group-item list-group-item-action <?php if(($_GET['page'] == 'cart')){echo "active";}?>">Cart</a>
                <a href="?page=contact" class="list-group-item list-group-item-action <?php if(($_GET['page'] == 'contact')){echo "active";}?>">Contact</a>
            </div>

        </div>
        <div class="col-lg-8">
            <h2 class="text-center">Sever</h2>
            <?php
            if (isset($_GET['page'])) {
                echo "Người dùng muốn đến  trang: " . $_GET['page'];
            }

            ?>
        </div>
    </div>
</div>
</body>
</html>
<?php
// Phương thức truyên dữ liệu : là phương thức người dùng truyền dữ liệu lên hệ thống
//1. Phương thức truyền dữ liệu kiểu POST : là những dữ liệu người dùng gửi lên SERVER thông qua form HTML
//2. Phương thức truyền dữ liệu kiểu GET : là những dữ liệu người dùng gửi lên SERVER thông qua URL
?>