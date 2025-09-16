<?php
$array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
$pares = 0;

foreach ($array as $num) {
    if ($num % 2 == 0) {
        $pares++;
    }
}

echo "Quantidade de valores pares: $pares\n";
?>
