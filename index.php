<?php
$limit = 4000000;
$x = 0;
$y = 1;

$sum = 0;

while ($x <= $limit) {
    if ($x % 2 === 0) {
        $sum += $x;
    }

    $next = $x + $y;
    $x = $y;
    $y = $x;
}


echo $sum;
