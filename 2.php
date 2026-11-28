<?php

$array = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

$sum = 0;

echo "Массив:\n";

for ($i = 0; $i < count($array); $i++) {

    for ($j = 0; $j < count($array[$i]); $j++) {
        echo $array[$i][$j] . " ";
    }

    echo "\n";
}

for ($i = 0; $i < count($array); $i++) {
    $sum += $array[$i][$i];
}

echo "Сумма главной диагонали: " . $sum;
