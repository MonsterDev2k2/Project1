<?php
include_once('header.php');
?>
<?php
if(isset($_GET['id'])){
    $prd_id = $_GET['id'];
    // Truy vấn dữ liệu sản phẩm theo ID
    $sql = "SELECT * FROM tbl_product WHERE prd_id = $prd_id";
    $result = mysqli_query($connect, $sql);
    $product = mysqli_fetch_array($result);
}
else {
    echo "<div id='product_alert' class='alert alert-danger'>Sản phẩm không tồn tại!</div>";
    include_once('footer.php');
    exit;
}
?>

<section class="py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="row gx-4 gx-lg-5 align-items-center">
            <div class="col-md-5">
                <img class="card-img-top mb-5 mb-md-0" src="uploads/<?= $product['prd_image'] ?>"
                     alt="<?= $product['prd_name'] ?>"/>
            </div>
            <div id="product_detail" class="col-md-6">
                <h2 class=" fw-bolder"><?= $product['prd_name'] ?></h2>
                <hr class="divider">
                <div class="fs-5">
                    <span id="product_prire" ><?= number_format($product['prd_price']) ?>₫</span>
                </div>
                <hr class="divider">
                <p class="book-info" data-id="<?= $product['prd_id'] ?>">
                    <br>
                    ISBN code: <b><?= $product['isbn_code'] ?></b><br>
                    Tác giả: <b><?= $product['prd_author'] ?></b><br>
                    Số trang: <b><?= $product['prd_page_number'] ?><br></b>
                    Năm xuất bản: <b><?= $product['prd_publication_year'] ?><br></b>
                    Năm tái bản: <b><?= $product['prd_reprinted_year'] ?><br></b>
                    NXB: <b>NXB Minh Hoàng</b><br>
                    Số lượng còn lại: <b><?= $product['prd_quantity'] ?></b>
                </p>
                <hr class="divider">
                <div class="">
                    <?php
                    if (isset($_POST['sbm'])){
                        $_SESSION['qtt'] = $_POST['qtt'];
                        header('location: Layouts/Master/add_to_cart.php?prd_id=' . $prd_id);
                    }
                    ?>
                    <br>
                    <form method="post">
                        <input class="form-control text-center me-3" id="inputQuantity" type="number" name="qtt" pattern="[0-9]*"
                               value="1"
                               style="max-width: 72px" min="1" max="<?= $product['prd_quantity'] ?>"/>
                        <br>
                        <button class="btn btn-outline-dark flex-shrink-0" type="submit" name="sbm">
                            <i class="bi-cart-fill me-1"></i>
                            Thêm vào giỏ hàng
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<section>
    <div  class="container">
        <div class="product-description mt-3">
            <div class="row" style="background-color: #d36262; border-radius: 4px 4px 0 0;">
                <div id="description" class="col-lg-2">
                    <h4>Mô tả sản phẩm</h4>
                </div>
            </div>
            <div style="border: 1px solid black; border-radius: 0 0 4px 4px;" class="row">
                <p><br> <?= nl2br($product['prd_description']) ?></p>
            </div>

        </div>
    </div>

</section>
<!-- Related items section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <h2 class="fw-bolder mb-4">Các sản phẩm liên quan</h2>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php
            $sql_new = "SELECT * FROM tbl_product WHERE cate_id = $product[cate_id] AND prd_id != $product[prd_id] ORDER BY RAND() LIMIT 4";
            $query_new = mysqli_query($connect, $sql_new);
            while ($row_new = mysqli_fetch_assoc($query_new)) {
            ?>
                <div class="col mb-5">
                    <div id="prd_box" class="card h-100">
                        <!-- Product image-->
                        <a href="?pagelayout=product&id=<?= $row_new['prd_id']; ?>"><img class="book-cover card-img-top" src="uploads/<?= $row_new['prd_image']; ?>" alt="..."/></a>
                        <!-- Product details-->
                        <div class="card-body p-4">
                            <div class="text-center">
                                <!-- Product name-->
                                <h6 class="fw-bolder"><?= $row_new['prd_name']; ?></h6>
                            </div>
                        </div>
                        <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                            <div class="text-center">
                                <!-- Product price -->
                                <div class="mb-2 fw-bold"><?= number_format($row_new['prd_price'], 0, ',', '.') ?>₫</div>
                                <?php
                                if($row_new['prd_quantity'] == 0){
                                    ?>
                                    <a class="btn btn-outline-danger mt-auto" >Đã hết hàng</a>
                                    <?php
                                }else {
                                    ?>
                                    <a class="btn btn-outline-dark mt-auto" href="?pagelayout=product&id=<?= $row_new['prd_id']; ?>">Chi tiết sản phẩm</a>
                                    <?php
                                }
                                ?>

                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>
<script>
    document.getElementById('inputQuantity').addEventListener('input', function (e) {
        const input = e.target;
        let value = input.value;

        // Xóa tất cả ký tự không phải số
        value = value.replace(/[^0-9]/g, '');

        // Ép giá trị nằm trong min và max nếu cần
        const min = parseInt(input.min);
        const max = parseInt(input.max);
        let num = parseInt(value);

        if (!isNaN(num)) {
            // if (num < min) num = min;
            // if (num > max) num = max;
            input.value = num;
        }
        // else {
        //     input.value = min;
        // }
    });
</script>
<?php include_once('footer.php'); ?>





