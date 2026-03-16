<?php
do {
    echo "Input Number x: ";
    $input = trim(fgets(STDIN));

    if (is_numeric($input)) {
        $x = (float)$input;
        $abs = abs($x);
        echo "The absolute value of x is: $abs\n";
        break;
    } else {
        echo "Incorrect, please re-enter.\n";
    }
}while (true);

?>