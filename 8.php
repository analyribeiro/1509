<?php
$a = 5;
$b = 10;

echo "Antes da troca: A = $a, B = $b" . PHP_EOL;

$temp = $a;
$a = $b;
$b = $temp;

echo "Depois da troca: A = $a, B = $b" . PHP_EOL;
?>
