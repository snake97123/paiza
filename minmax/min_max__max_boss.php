<?php

$n = (int) trim(fgets(STDIN));
$a = array_map('intval', explode(' ', trim(fgets(STDIN))));

$max = $a[0];

for ($i = 1; $i < $n; $i++) {
    if ($a[$i] > $max) {
        $max = $a[$i];
    }
}

echo $max . PHP_EOL;