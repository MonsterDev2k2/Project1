<?php
// Dùng 1 vòng lặp duy nhất để tính tổng 1+3+5+...+49 hoặc 2+4+6+...+50

$a = 1;
$b = 2;
$tongchan = 0;
$tongle = 0;
do {
    $tongchan += $b;
    $b += 2;
}while($b > 50);
echo "Tổng các số chẵn từ 1 đến 50 là: " . $tongchan;
?>