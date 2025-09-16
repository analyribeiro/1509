<?php
function contarVogais($str) {
    preg_match_all('/[aeiouAEIOU]/', $str, $matches);
    return count($matches[0]);
}

echo contarVogais("Programação PHP");
?>
