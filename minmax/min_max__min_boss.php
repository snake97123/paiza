<?php
    $n = (int) trim(fgets(STDIN));
    $a = array_map('intval', explode(' ', trim(fgets(STDIN))));
    
    $min = $a[0];
    
    for($i = 1; $i < $n; $i++) {
        if($a[$i] < $min) {
            $min = $a[$i];
        }
    }
    
    echo $min . PHP_EOL;
?>