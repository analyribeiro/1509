<?php
$letra = "e";

if (in_array(strtolower($letra), ["a", "e", "i", "o", "u"])) {
    echo "$letra é vogal" . PHP_EOL;
} else {
    echo "$letra é consoante" . PHP_EOL;
}
?>
