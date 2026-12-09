<?php

function lowerBound(array $codes, int $length, int $target): int
{
    $left = 0;
    $right = $length;

    while ($left < $right) {
        $mid = intdiv($left + $right, 2);

        if ($codes[$mid] < $target) {
            $left = $mid + 1;
        } else {
            $right = $mid;
        }
    }

    return $left;
}

[$n, $x] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$codes = array_map('intval', explode(' ', trim(fgets(STDIN))));

$first = lowerBound($codes, $n, $x);
// 商品コードは整数なので、X より大きい値は X + 1 以上となる。
$afterLast = lowerBound($codes, $n, $x + 1);

$answer = $afterLast - $first;

echo $answer . PHP_EOL;
