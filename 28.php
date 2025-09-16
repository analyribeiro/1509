<?php
$n = 10;
$a = 0;
$b = 1;

echo "Sequência de Fibonacci até $n termos:" . PHP_EOL;

for ($i = 0; $i < $n; $i++) {
    echo $a . PHP_EOL;
    $temp = $a + $b;
    $a = $b;
    $b = $temp;
}
?>
