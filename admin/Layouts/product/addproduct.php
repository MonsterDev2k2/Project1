<?php
$sql_cate = 'SELECT * FROM tbl_category ORDER BY cate_id ASC';
$query_cate = mysqli_query($connect, $sql_cate);

if (isset($_POST['add_product'])) {
    $isbn = $_POST['isbn_code'];
    $name = $_POST['prd_name'];
    $price = $_POST['prd_price'];
    $quantity = $_POST['prd_quantity'];
    $author = $_POST['prd_author'];
    $pages = $_POST['prd_page_number'];
    $year = $_POST['prd_publication_year'];
    $reprint = $_POST['prd_reprinted_year'];
    $cate_id = $_POST['cate_id'];

    $image = $_FILES['prd_image']['name'];
    $image_tmp = $_FILES['prd_image']['tmp_name'];

    $sql = "INSERT INTO tbl_product 
            (isbn_code, prd_name, prd_price, prd_quantity, prd_image, prd_author, prd_page_number, prd_publication_year, prd_reprinted_year, cate_id)
            VALUES 
            ('$isbn', '$name', '$price', '$quantity', '$image', '$author', '$pages', '$year', '$reprint', '$cate_id')";
    mysqli_query($connect, $sql);
    move_uploaded_file($image_tmp, "uploads/$image");
    copy("uploads/$image", "../user/uploads/$image");

    header("location:index.php?pagelayout=addproduct");
}
?>

<div id="row-4" class="col-lg-10">
    <pre><p id="text-2"><span><i class="fa-solid fa-house"></i></span><span> /  Thêm sản phẩm mới</span></p></pre>
    <h2>Thêm sách</h2>
    <p><br></p>

    <div id="row-5" class="row">
        <div class="col-lg-12">
            <form method="post" enctype="multipart/form-data" role="form">
                <h6>Mã ISBN:</h6>
                <input type="text" name="isbn_code" class="form-control" placeholder="Mã ISBN..." required>

                <h6>Tên sách:</h6>
                <input type="text" name="prd_name" class="form-control" placeholder="Tên sách..." required>

                <h6>Giá (VNĐ):</h6>
                <input type="number" name="prd_price" class="form-control" placeholder="Giá..." required>

                <h6>Số lượng:</h6>
                <input type="number" name="prd_quantity" class="form-control" placeholder="Số lượng...">

                <h6>Tác giả:</h6>
                <input type="text" name="prd_author" class="form-control" placeholder="Tác giả..." required>

                <h6>Số trang:</h6>
                <input type="number" name="prd_page_number" class="form-control" placeholder="Số trang..." required>

                <h6>Năm xuất bản:</h6>
                <input type="number" name="prd_publication_year" class="form-control" min="1900" max="2099" required>

                <h6>Năm tái bản:</h6>
                <input type="number" name="prd_reprinted_year" class="form-control" min="1900" max="2099" required>

                <h6>Danh mục:</h6>
                <select name="cate_id" class="form-control" required>
                    <?php while ($item = mysqli_fetch_assoc($query_cate)) { ?>
                        <option value="<?= $item['cate_id'] ?>"><?= $item['cate_name'] ?></option>
                    <?php } ?>
                </select>

                <h6>Ảnh bìa sách:</h6>
                <input type="file" name="prd_image" class="form-control" required>

                <br>
                <button type="submit" id="btn-3" name="add_product">Thêm mới</button>
                <button type="reset" id="btn-2">Làm mới</button>
            </form>
        </div>
    </div>
</div>
