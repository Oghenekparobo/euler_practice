<?php

$limit = 1000;
$sum = 0;


for ($i = 1; $i < $limit; $i++) {
    if ($i % 3 === 0 || $i % 5 === 0) {
        $sum += $i;
    }
}


echo "The sum of all the multiples of 3 or 5 below $limit is: $sum\n";
