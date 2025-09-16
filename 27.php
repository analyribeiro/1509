<?php
$num = 5;
$fatorial = 1;

for ($i = 1; $i <= $num; $i++) {
    $fatorial *= $i;
}

echo "Fatorial de $num é: $fatorial" . PHP_EOL;
?>
