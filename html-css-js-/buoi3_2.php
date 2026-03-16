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
            <form method="POST">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                    <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
                </div>
                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" id="exampleInputPassword1">
                </div>
                <button name="login" type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
        <div class="col-lg-8">
            <h2 class="text-center">Sever</h2>
            <?php
            if (isset($_POST['login'])) {
                echo $_POST["email"] . "<br>";
                echo $_POST["password"] . "<br>";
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