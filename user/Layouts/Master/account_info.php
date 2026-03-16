<?php
include_once "header.php";
if (isset($_SESSION['cus_username'])) {
    $username = $_SESSION['cus_username'];
}
$sql = "SELECT * FROM tbl_customer WHERE cus_username = '$username'";
$query = mysqli_query($connect, $sql);
$item = mysqli_fetch_array($query);
?>
<?php
if (isset($_POST['change1'])) {
    $password = $_POST['cus_password'];
//    $fullname = $_POST['fullname'];
    $re_password = $_POST['re_password'];
//    $address = $_POST['address'];
    if($re_password == $password){
        $sql_change = "UPDATE tbl_customer 
                        SET cus_pass = '$password'
                        WHERE cus_username = '$username'";
        $query_change = mysqli_query($connect, $sql_change);
        header('Location: ?pagelayout=account_info');
    }
    else {
        echo '<div class="alert alert-danger"> Nhập lại mật khẩu không đúng </div>';
    }
}
if (isset($_POST['change2'])) {
    $fullname = $_POST['fullname'];
        $sql_change = "UPDATE tbl_customer 
                        SET fullname = '$fullname'
                        WHERE cus_username = '$username'";
        $query_change = mysqli_query($connect, $sql_change);
        header('Location: ?pagelayout=account_info');
}
if (isset($_POST['change3'])) {
    $address = $_POST['address'];
    $sql_change = "UPDATE tbl_customer 
                        SET cus_address = '$address'
                        WHERE cus_username = '$username'";
    $query_change = mysqli_query($connect, $sql_change);
    header('Location: ?pagelayout=account_info');
}
?>

<div class="container py-5">
    <h2 class="mb-4">Thông tin tài khoản</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Tài khoản đăng nhập :</label>
                <div class="col-sm-10">
                    <input type="text" readonly class="form-control-plaintext" value="<?= $item['cus_username'] ?>">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Mật khẩu :</label>
                <div class="col-sm-10">
                    <input type="password" readonly class="form-control-plaintext" value="<?= $item['cus_pass'] ?>">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Tên khách hàng :</label>
                <div class="col-sm-10">
                    <input type="text" readonly class="form-control-plaintext" value="<?= $item['fullname'] ?>">
                </div>
            </div>

<!--            <div class="mb-3 row">-->
<!--                <label class="col-sm-2 col-form-label">Email : </label>-->
<!--                <div class="col-sm-10">-->
<!--                    <input type="email" readonly class="form-control-plaintext" value="nguyenvana@gmail.com">-->
<!--                </div>-->
<!--            </div>-->

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Số điện thoại :</label>
                <div class="col-sm-10">
                    <input type="tel" readonly class="form-control-plaintext" value="<?= $item['cus_phone'] ?>">
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-2 col-form-label">Địa chỉ :</label>
                <div class="col-sm-10">
                    <textarea readonly class="form-control-plaintext"><?= $item['cus_address'] ?></textarea>
                </div>
            </div>

            <form action="" method="post">
                <button class="btn btn-outline-primary" name="change_password" type="submit" >Đổi mật khẩu</button>
                <button class="btn btn-outline-warning" name="change_name" type="submit" >Đổi tên</button>
                <button class="btn btn-outline-secondary" name="change_address" type="submit" >Đổi địa chỉ</button>
                <hr>
                <?php
                if(isset($_POST['change_password'])){
                ?>
                    <div class="row">
                        <div class="col-lg-4">
                            <label for="password">Mật khẩu mới:</label>
                            <input type="password" id="password" name="cus_password" class="form-control">
                        </div>
                        <div class="col-lg-8"></div>
                        <div class="col-lg-4">
                            <label for="confirm_password">Nhập lại mật khẩu mới:</label>
                            <input type="password" id="confirm_password" name="re_password" class="form-control">
                        </div>
                        <div class="col-lg-8"></div>
                        <div class="col-lg-2">
                            <br>
                            <button name="change1" type="submit" class="btn btn-outline-dark">Thay đổi</button>
                        </div>
                    </div>
                <?php
                }
                ?>
                <?php
                if(isset($_POST['change_name'])){
                    ?>
                    <div class="row">
                        <div class="col-lg-4">
                            <label for="fullname">Tên mới:</label>
                            <input type="text" id="fullname" name="fullname" class="form-control">
                        </div>
                        <div class="col-lg-8"></div>
                        <div class="col-lg-2">
                            <br>
                            <button name="change2" type="submit" class="btn btn-outline-dark">Thay đổi</button>
                        </div>
                    </div>
                    <?php
                }
                ?>
                <?php
                if(isset($_POST['change_address'])){
                    ?>
                    <div class="row">
                        <div class="col-lg-4">
                            <label for="address">Địa chỉ mới:</label>
                            <input type="text" id="address" name="address" class="form-control">
                        </div>
                        <div class="col-lg-8"></div>
                        <div class="col-lg-2">
                            <br>
                            <button name="change3" type="submit" class="btn btn-outline-dark">Thay đổi</button>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </form>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>