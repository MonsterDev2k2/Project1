<?php

    $cate_id = $_GET['cate_id'];
    $sql_select = "SELECT * FROM tbl_category WHERE cate_id = $cate_id";
    $item = mysqli_fetch_assoc(mysqli_query($connect, $sql_select));
    if (isset($_POST['sbm'])) {
        // nhận giá trị từ name của ô input
        $cate_name = $_POST['cate_name'];
        // Tìm kiếm bản ghi trong CSDL
        $sql_check = "SELECT cate_name FROM tbl_category WHERE cate_name = '$cate_name'";
        // Đếm số lượng bản ghi
        $check = mysqli_num_rows(mysqli_query($connect, $sql_check));
        if ($check == 0) {
            // Viết sql thêm mới
            $sql = "UPDATE tbl_category SET cate_name = '$cate_name' WHERE cate_id = $cate_id";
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
    <h2>Sửa danh mục</h2>
    <p><br></p>
    <div id="row-5" class="row">
        <div class="col-lg-12">
            <?php
            if (isset($error)) {
                echo $error;
            }

            ?>
            <h6> Danh mục: <?= $item['cate_name'] ?> </h6>
            <form action="" role="form" method="post">
                <label id="label-1" for=""></label>
                <input required type="text" name="cate_name" class="form-control" value="<?= $item['cate_name'] ?>" placeholder="Tên danh mục mới....">
                <button type="submit" id="btn-3" name="sbm">Thay đổi</button>
                <button id="btn-2">Làm mới</button>
            </form>

        </div>
    </div>



</div>
