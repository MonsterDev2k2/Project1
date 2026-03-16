<footer style="margin: 0; font-family: Arial, sans-serif; background-color: #d5d5d5;" >
    <p><hr><br></p>

    <div style="max-width: 1200px; margin: auto; padding: 20px;">
        <div style="display: flex; flex-wrap: wrap;">

            <div style="flex: 0 0 8.333%; max-width: 8.333%; padding: 10px;"></div>

            <div style="flex: 0 0 25%; max-width: 25%; padding: 10px;">
                <h5 style="color: rgb(0, 0, 0);font-size: 18px; font-weight: bold; margin-bottom: 10px;">SỰ KIỆN SÁCH</h5>
                <p style="font-size: 15px; font-weight: 500; line-height: 1.8;">
                    <a href="<?php if (isset($_SESSION['cus_username'])) {?>
                        ?pagelayout=order_history
                        <?php }else { ?>
                        ?pagelayout=login
                        <?php } ?>
                        " style="text-decoration: none; color: rgb(0, 0, 0);">LỊCH SỬ MUA HÀNG</a><br>
                    <a href="<?php if (isset($_SESSION['cus_username'])) {?>
                        ?pagelayout=account_info
                        <?php }else { ?>
                        ?pagelayout=login
                        <?php } ?>" style="text-decoration: none; color: rgb(0, 0, 0);">THÔNG TIN TÀI KHOẢN</a><br>
                    <a href="#" style="text-decoration: none; color: rgb(0, 0, 0);">ƯU ĐÃI LỚN MỪNG WINGS BOOK 7 TUỔI</a><br>
                    <a href="#" style="text-decoration: none; color: #FF0000;">Xem Thêm >></a>
                </p>
            </div>

            <div style="flex: 0 0 33.333%; max-width: 33.333%; padding: 10px;">
                <h5 style="color: rgb(0, 0, 0);font-size: 18px; font-weight: bold; margin-bottom: 10px;">NHÀ XUẤT BẢN MINH HOÀNG</h5>
                <p style="font-size: 15px; font-weight: 500; color: rgb(0, 0, 0); line-height: 1.8;">
                    Người sáng lập: HOÀNG & GIANG<br>
                    Địa chỉ: số 100, Tiền Phong, Thường Tín, Hà Nội<br>
                    Số điện thoại: (+84) 1900571595<br>
                    Email: lminhhoang2401@gmail.com
                </p>
            </div>

            <div style="flex: 0 0 25%; max-width: 25%; padding: 10px;">
                <h5 style="color: rgb(0, 0, 0);font-size: 18px; font-weight: bold; margin-bottom: 10px;">KẾT NỐI VỚI CHÚNG TÔI</h5>
                <p style="font-size: 15px; font-weight: 500; color: rgb(0, 0, 0); line-height: 1.8;">
                    <a href="#" style="text-decoration: none; color: inherit;">Thông tin liên hệ</a><br>
                    Mạng xã hội:<br>
                    <span style="font-size: 22px; margin-right: 10px;">🔗</span>
                    <a href="#" style="font-size: 22px; color: #1877F2; text-decoration: none;"><span class="fa-brands fa-facebook-f"></span></a>
                    &nbsp;
                    <a href="#" style="font-size: 22px; color: #E1306C; text-decoration: none;"><span class="fa-brands fa-instagram"></span></a>
                    &nbsp;
                    <a href="#" style="font-size: 22px; color: #FF0000; text-decoration: none;"><span class="fa-brands fa-youtube"></span></a>
                </p>
            </div>

        </div>
    </div>
</footer>