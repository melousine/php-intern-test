<?php
$o = 7;

for ($i = 1; $i <= $o; $i++) {
    for ($j = 1; $j <= $o; $j++) {
        if ($i == $j || $i + $j == $o + 1) {
            echo " x ";
        } else {
            echo " o ";
        }
    }
    echo "\n";
}
?>
