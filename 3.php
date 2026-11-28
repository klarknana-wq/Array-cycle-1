<?php

$array = [1, 2, 2, 2, 3, 4, 4, 5, 5, 5, 5, 2];

$maxCount = 1;
$currentCount = 1;

$maxNumber = $array[0];

for ($i = 1; $i < count($array); $i++) {

    if ($array[$i] == $array[$i - 1]) {

        $currentCount++;

    } else {

        $currentCount = 1;
    }

    if ($currentCount > $maxCount) {

        $maxCount = $currentCount;
        $maxNumber = $array[$i];
    }
}

echo "Самая длинная последовательность: ";
echo $maxNumber . "\n";

echo "Количество повторений: ";
echo $maxCount;
