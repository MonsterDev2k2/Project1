<div style="position: relative; display: inline-block;">
    <img src="img/banner7.jpg" alt="Ảnh mẫu" style="width: 100%; height: 320px">
    <h3 style="
      position: absolute;
      top: 10px;
      left: 130px;
      color: white;
      padding: 5px;
      line-height: 300px;
  ">
        TRANG CHỦ/ <?php
        switch ($_GET['pagelayout']) {
            case 'allproducts': echo "TẤT CẢ SẢN PHẨM"; break;
            case 'categories': switch ($_GET['cate_id']) {
                case 1 : echo "SÁCH VĂN HỌC"; break;
                case 2 : echo "SÁCH THIẾU NHI"; break;
                case 3 : echo "SÁCH KHOA HỌC"; break;
            }
        }
        ?>
    </h3>
</div>