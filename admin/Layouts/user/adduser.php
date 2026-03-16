<?php
$sql = "SELECT * FROM tbl_user ORDER BY user_id ASC";
$query = mysqli_query($connect, $sql);

if (isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $userpass = $_POST['userpass'];
    $fullname = $_POST['fullname'];
    $user_level = $_POST['user_level'];

    // Mã hóa mật khẩu (ví dụ: dùng password_hash)
//    $hashed_password = password_hash($userpass, PASSWORD_DEFAULT);

    $sql_user = "INSERT INTO tbl_user (username, userpass, fullname, user_level)
                 VALUES ('$username', '$hashed_password', '$fullname', '$user_level')";

    mysqli_query($connect, $sql_user);

    header("Location: index.php?pagelayout=usermanage");
    exit;
}
?>

<div id="row-4" class="col-lg-10">
    <pre><p id="text-2"><span><i class="fa-solid fa-house"></i></span><span> /  Trang chủ quản trị</span> </p></pre>
    <h2>Thêm người dùng</h2>
    <p><br></p>

    <div id="row-5" class="row">
        <div class="col-lg-12">
            <form action="" role="form" method="post">
                <h6>Tên đăng nhập:</h6>
                <input required type="text" name="username" class="form-control" placeholder="">

                <h6>Mật khẩu:</h6>
                <input required type="password" name="userpass" class="form-control" placeholder="">

                <h6>Họ và tên:</h6>
                <input type="text" name="fullname" class="form-control" placeholder="">

                <h6>Phân quyền:</h6>
                <select name="user_level" class="form-control" required>
                    <option value="1">Quản trị viên</option>
                    <option value="2">Tác giả</option>
                    <option value="3">Biên tập viên</option>
                    <option value="4">Nhân viên</option>
                </select>

                <br>
                <button type="submit" id="btn-3" name="add_user">Thêm mới</button>
                <button id="btn-2" type="reset">Làm mới</button>
            </form>
        </div>
    </div>
</div>
