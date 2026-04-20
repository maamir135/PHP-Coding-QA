<?php 
// Swap the values without third variable 
    $a = 7;
    $b = 8;

    [$a, $b] = [$b, $a];
    echo $a;
    echo $b;
?>