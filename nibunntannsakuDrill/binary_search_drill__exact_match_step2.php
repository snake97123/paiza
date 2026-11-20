<?php

[$n, $x] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$codes = array_map('intval', explode(' ', trim(fgets(STDIN))));

// X 以上になる最初の位置を二分探索する。
$left = 0;
$right = $n;
while ($left < $right) {
    $mid = intdiv($left + $right, 2);
    if ($codes[$mid] < $x) {
        $left = $mid + 1;
    } else {
        $right = $mid;
    }
}

$position = ($left < $n && $codes[$left] === $x) ? $left + 1 : -1;
echo $position, "\n";
