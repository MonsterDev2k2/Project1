<?php
echo "Nhập vào giai thừa n: ";
$n = (int)fgets(STDIN);
$a = 1;
//for ($j = 1; $j <= $n; $j++) {
//    $a *= $j;
//}
while ($n >= 1) {
    $a *= $n;
    $n--;
}
echo "giá trị n! là: " . $a;
?>