<?php
$a = 10;
$b = 5;
$operacao = "+"; // opções: +, -, *, /

switch ($operacao) {
    case "+": echo "Resultado: " . ($a + $b) . PHP_EOL; break;
    case "-": echo "Resultado: " . ($a - $b) . PHP_EOL; break;
    case "*": echo "Resultado: " . ($a * $b) . PHP_EOL; break;
    case "/": echo "Resultado: " . ($a / $b) . PHP_EOL; break;
    default: echo "Operação inválida!" . PHP_EOL;
}
?>
