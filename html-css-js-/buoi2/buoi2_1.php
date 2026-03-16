<?php
// Dùng 1 vòng lặp duy nhất để tính tổng 1+3+5+...+49 hoặc 2+4+6+...+50
$b = 2;
$tongchan = 0;
$tongle = 0;
while($b <= 50){
    $tongchan += $b;
    $b += 2;
};
echo "Tổng các số chẵn từ 1 đến 50 là: " . $tongchan . "\n";
for ($i = 1; $i <= 50; $i+=2) {
    $tongle += $i;
}
echo "Tổng các số lẻ từ 1 đến 50 là: " . $tongle;
?>
