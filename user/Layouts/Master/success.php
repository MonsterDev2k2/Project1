<?php
include_once "header.php";
?>
<main class="container py-5">
    <div class="text-center">
        <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
        <h2 class="mt-4">Đặt hàng thành công!</h2>
        <p class="lead">Cảm ơn bạn đã mua hàng tại cửa hàng của chúng tôi.</p>
        <div class="alert alert-info mt-4">
            <p>Chúng tôi sẽ sớm xử lý và chuyển hàng cho bạn.</p>
            <p>Bạn có thể theo dõi trạng thái đơn hàng trong "Lịch sử mua hàng".</p>
            <p>Nếu đã nhận được hàng hãy bấm xác nhận giúp chúng tôi trong "Chi tiết đơn hàng".</p>
        </div>
        <div class="mt-4">
            <a href="index.php" class="btn btn-primary me-3">
                <i class="fas fa-shopping-cart"></i> Tiếp tục mua sắm
            </a>
            <a href="?pagelayout=order_history" class="btn btn-secondary">
                <i class="fas fa-list"></i> Xem lịch sử mua của bạn
            </a>
        </div>
    </div>
</main>
<?php
include_once "footer.php";
?>
