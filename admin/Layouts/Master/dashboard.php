<?php
$total_year_1 = 0;
$total_year_2 = 0;
$total_year = 0;

// Lấy năm từ URL hoặc dùng năm hiện tại
$year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');

// Truy vấn doanh thu theo tháng
$sql = "SELECT 
            MONTH(ord_buy_date) AS month, 
            SUM(ord_total_price) AS revenue
        FROM tbl_order
        WHERE ord_status = 5 AND YEAR(ord_buy_date) = $year
        GROUP BY MONTH(ord_buy_date)
        ORDER BY YEAR(ord_buy_date) ASC";

$result = mysqli_query($connect, $sql);

// Khởi tạo mảng doanh thu 12 tháng (1–12)
$monthlyRevenue = array_fill(1, 12, 0);

// Gán dữ liệu vào mảng
while ($row = $result->fetch_assoc()) {
    $monthlyRevenue[(int)$row['month']] = (int)$row['revenue'];
}

// Tính tổng
$totalRevenue = array_sum($monthlyRevenue);
?>

<div id="row-4" class="col-lg-10">
    <p id="text-2"><a style="color: black;" href="index.php"><i class="fa-solid fa-house"></i></a> /  Trang chủ quản trị </p>
    <h2>Báo cáo doanh thu theo tháng (năm <?php echo $year; ?>)</h2>
    <p><br></p>
    <div class="row" id="row-5">
        <div class="col-lg-12">
            <table style="text-align: center">
                <tbody id="table-1">
                <tr style="font-weight: bold;" id="td-1">
                    <td colspan="6" class="td-2" style="text-align: center;">
                        <form action="" method="get">
                            <label for="year">Chọn năm:</label>
                            <select class="btn btn-outline-dark" name="year" id="year">
                                <?php
                                $sql_check_year = "SELECT YEAR(ord_buy_date) AS year FROM tbl_order
                                  GROUP BY YEAR(ord_buy_date)
                                  ORDER BY YEAR(ord_buy_date) ASC ";
                                $query_check_year = mysqli_query($connect, $sql_check_year);
                                while ($row1 = mysqli_fetch_array($query_check_year)) {

                                $selected = $year == $row1['year'] ? " selected" : "";
                                    echo "<option $selected value='" . $row1['year'] . "'>" . $row1['year'] . "</option>";
                                }
                                ?>
                            </select>
                            <?php
                            if(isset($_GET['year'])){
                                $_SESSION['new_year'] = date("Y");
                            }
                            ?>
                            <input class="btn btn-outline-dark" type="submit" value="Xem báo cáo" name="sbm">
                        </form>
                    </td>
                </tr>
                <tr style="font-weight: bold;">
                    <td class="td-2">Tháng 1</td>
                    <td class="td-2">Tháng 2</td>
                    <td class="td-2">Tháng 3</td>
                    <td class="td-2">Tháng 4</td>
                    <td class="td-2">Tháng 5</td>
                    <td class="td-2">Tháng 6</td>
                </tr>
                <tr>
                    <?php
                    for($i = 1; $i < 7; $i ++) {
                        $sql_total = "SELECT SUM(ord_total_price) total FROM tbl_order WHERE MONTH(ord_buy_date) = $i AND YEAR(ord_buy_date) = $year";
                        $query_total = mysqli_query($connect, $sql_total);
                        $total = mysqli_fetch_array($query_total);
                        echo "<td class='td-2'>" . number_format($total['total']) . " đ</td>";
                        $total_year_1 += $total['total'];
                    }
                    ?>
                </tr>
                <tr style="font-weight: bold;">
                    <td class="td-2">Tháng 7</td>
                    <td class="td-2">Tháng 8</td>
                    <td class="td-2">Tháng 9</td>
                    <td class="td-2">Tháng 10</td>
                    <td class="td-2">Tháng 11</td>
                    <td class="td-2">Tháng 12</td>
                </tr>
                <tr>
                    <?php
                    for($i = 7; $i < 13; $i ++) {
                        $sql_total = "SELECT SUM(ord_total_price) total FROM tbl_order WHERE MONTH(ord_buy_date) = $i AND YEAR(ord_buy_date) = $year";
                        $query_total = mysqli_query($connect, $sql_total);
                        $total = mysqli_fetch_array($query_total);
                        echo "<td class='td-2'>" . number_format($total['total']) . " đ</td>";
                        $total_year_2 += $total['total'];
                    }
                    ?>
                </tr>
                <tr style="font-weight: bold;">
                    <td colspan="6" class="td-2" style="text-align: center;">
                        Tổng tiền cả năm: <?php $total_year = $total_year_2 + $total_year_1; echo number_format($total_year); ?> đ
                    </td>
                </tr>
                </tbody>
            </table>
            <table>
                <tbody id="table-1">

                </tbody>
            </table>
        </div>
    </div>

<!--    <form method="GET" action="">-->
<!--        <label for="year">Chọn năm:</label>-->
<!--        <select name="year" id="year">-->
<!--            --><?php
//            for ($y = date('Y'); $y >= 2020; $y--) {
//                $selected = ($y == $year) ? 'selected' : '';
//                echo "<option value='$y' $selected>$y</option>";
//            }
//            ?>
<!--        </select>-->
<!--        <input type="submit" value="Xem báo cáo">-->
<!--    </form>-->
<!---->
<!--    <table>-->
<!--        <thead>-->
<!--        <tr>-->
<!--            <th>Tháng</th>-->
<!--            <th>Doanh thu (VNĐ)</th>-->
<!--        </tr>-->
<!--        </thead>-->
<!--        <tbody>-->
<!--        --><?php
//        $months = [
//            1 => 'Tháng 1', 2 => 'Tháng 2', 3 => 'Tháng 3',
//            4 => 'Tháng 4', 5 => 'Tháng 5', 6 => 'Tháng 6',
//            7 => 'Tháng 7', 8 => 'Tháng 8', 9 => 'Tháng 9',
//            10 => 'Tháng 10', 11 => 'Tháng 11', 12 => 'Tháng 12'
//        ];
//
//        foreach ($monthlyRevenue as $m => $revenue) {
//            echo "<tr>";
//            echo "<td class='month'>{$months[$m]}</td>";
//            echo "<td>" . number_format($revenue, 0, ',', '.') . " ₫</td>";
//            echo "</tr>";
//        }
//        ?>
<!--        </tbody>-->
<!--        <tfoot>-->
<!--        <tr>-->
<!--            <td class="month">Tổng cộng</td>-->
<!--            <td>--><?php //echo number_format($totalRevenue, 0, ',', '.') . " ₫"; ?><!--</td>-->
<!--        </tr>-->
<!--        </tfoot>-->
<!--    </table>-->
    <script>
        if (performance.navigation.type === 1) {
            const params = new URLSearchParams(window.location.search);
            params.set('year', '2025');
            location.href = window.location.pathname + '?' + params.toString();
        }
    </script>

</div>