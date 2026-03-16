<?php

if(isset($_POST["sbm"])){
    $username = $_POST["cus_username"];
    $password = $_POST["cus_password"];
    $sql = "SELECT * FROM tbl_customer WHERE cus_username = '$username' AND cus_pass = '$password'";
    $query = mysqli_query($connect, $sql);
    $check = mysqli_num_rows($query);
    if ($check == 1) {
        $_SESSION['cus_username'] = $username;
        $_SESSION['cus_password'] = $password;
        header("location:index.php");
    }
    else {
        $error = '<div class="alert alert-danger">Tài khoản không hợp lệ!</div>';
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #e0f7fa;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-container {
            background: white;
            padding: 40px;
            width: 350px; /* Đặt width của form là 50% màn hình */
            max-width: 600px; /* Giới hạn tối đa độ rộng để tránh quá rộng trên màn hình lớn */
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .form-container h2 {
            margin-bottom: 25px;
        }
        .form-container form {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        input[type=text], input[type=password] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            width: 90%;
            background-color: #2196F3;
            color: white;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        a {
            margin-top: 20px;
            text-align: center;
            color: #333;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="form-container">
    <h2>Đăng nhập</h2>
    <?php
    if (isset($error)) {
        echo $error;
    }
    ?>
    <form method="post">
        <input type="text" name="cus_username" placeholder="Tên người dùng" required>
        <input type="password" name="cus_password" placeholder="Mật khẩu" required>
        <button type="submit" name="sbm" >Đăng nhập</button>
    </form>
    <br>
    <p>Chưa có tài khoản?<a style="color: #0c63e4" href="?pagelayout=register"> Đăng ký</a></p>
</div>
</body>
</html>
