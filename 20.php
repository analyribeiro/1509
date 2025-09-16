<?php
$senhaCorreta = "1234";
$senhaDigitada = "1234";

if ($senhaDigitada === $senhaCorreta) {
    echo "Senha correta! Acesso liberado." . PHP_EOL;
} else {
    echo "Senha incorreta! Acesso negado." . PHP_EOL;
}
?>
