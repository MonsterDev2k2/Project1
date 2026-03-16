<?php
if (isset($_POST['sbm'])) {
    // nhận giá trị từ name của ô input
    $cate_name = $_POST['cate_name'];
    // Tìm kiếm bản ghi trong CSDL
    $sql_check = "SELECT cate_name FROM tbl_category WHERE cate_name = '$cate_name'";
    // Đếm số lượng bản ghi
    $check = mysqli_num_rows(mysqli_query($connect, $sql_check));
    if ($check == 0) {
        // Viết sql thêm mới
        $sql = "INSERT INTO tbl_category (cate_name) values ('$cate_name')";
        mysqli_query($connect, $sql);
        header("location: ?pagelayout=catemanage");
    }
    else {
        $error = '<p id="text-3">Danh mục đã tồn tại!</p>';
    }

}

?>

<div id="row-4" class="col-lg-10">
    <pre><p id="text-2"><span><i class="fa-solid fa-house"></i></span><span> /  Trang chủ quản trị</span> </p></pre>
    <h2>Thêm danh mục</h2>
    <p><br></p>
    <div id="row-5" class="row">
        <div class="col-lg-12">
            <?php
            if (isset($error)) {
                echo $error;
            }

            ?>
            <h6> Tên danh mục:</h6>
            <form action="" role="form" method="post">
                <label id="label-1" for=""></label>
                <input required type="text" name="cate_name" class="form-control" placeholder="Tên danh mục....">
                <button type="submit" id="btn-3" name="sbm">Thêm mới</button>
                <button id="btn-2">Làm mới</button>
            </form>

        </div>
    </div>



</div>