<?php
$matriz = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

$soma = 0;
foreach ($matriz as $linha) {
    $soma += array_sum($linha);
}

echo "Soma dos elementos: $soma\n";
?>
