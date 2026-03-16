<?php
include_once "Config/connect.php";
$sql_check = mysqli_query($connect, "SELECT * FROM `tbl_customer`");
$compare = mysqli_fetch_array($sql_check);
?>

<?php
if(isset($_POST['sbm'])){
    $username = $_POST['cus_username'];
    $password = $_POST['cus_password'];
    $fullname = $_POST['fullname'];
    $re_password = $_POST['re_password'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    if($re_password == $password){
        if($username != $compare['cus_username']){
            if($phone != $compare['cus_phone']){

                $sql = "INSERT INTO tbl_customer (cus_username, cus_pass, fullname, cus_address, cus_phone) 
                VALUES ('$username', '$password', '$fullname', '$address', '$phone')";
                mysqli_query($connect, $sql);
                $_SESSION['username'] = $username;
                $_SESSION['password'] = $password;
                header("location:index.php");
            }else {
                $error = '<div class="alert alert-danger"> Số điện thoại đã được đăng ký </div>';
            }
        }else {
            $error = '<div class="alert alert-danger"> Tài khoản đã tồn tại </div>';
        }
    }
    else {
        $error = '<div class="alert alert-danger"> Nhập lại mật khẩu không đúng </div>';
    }

}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-container {
            height: 800px;
            background: white;
            padding: 40px;
            width: 550px;
            max-width: 600px;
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
        input{
            width: 450px;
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
    <h2>Đăng ký tài khoản</h2>
    <?php
    if(isset($error)){
        echo $error;
    }
    ?>
    <form action="" method="post">
        <div class="form-group">
            <label for="username">Tài khoản:</label>
            <input type="text" id="username" name="cus_username" value="<?php if(isset($_POST['cus_username'])){ echo $_POST['cus_username'];} ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Mật khẩu:</label>
            <input type="password" id="password" name="cus_password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Nhập lại mật khẩu:</label>
            <input type="password" id="confirm_password" name="re_password" required>
        </div>

        <div class="form-group">
            <label for="fullname">Họ và tên:</label>
            <input type="text" id="fullname" name="fullname" value="<?php if(isset($_POST['fullname'])){ echo $_POST['fullname'];} ?>" required>
        </div>

        <div class="form-group">
            <label for="address">Địa chỉ:</label>
            <input type="text" id="address" name="address" value="<?php if(isset($_POST['address'])){ echo $_POST['address'];} ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Số điện thoại:</label>
            <input type="tel" placeholder="10 số, bắt đầu bằng 0" id="phone" name="phone" pattern="0[0-9]{9}" value="<?php if(isset($_POST['phone'])){ echo $_POST['phone'];} ?>" required>
        </div>
        <button name="sbm" type="submit" >Đăng ký</button>
    </form>
    <br>
    <p>Đã có tài khoản?<a style="color: #0c63e4" href="?pagelayout=login"> Đăng nhập</a></p>
</div>
</body>
</html>
