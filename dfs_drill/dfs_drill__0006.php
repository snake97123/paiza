<?php

function buildTree(int $n): array
{
    $tree = array_fill(1, $n, []);

    for ($i = 0; $i < $n - 1; $i++) {
        [$a, $b] = array_map('intval', explode(' ', trim(fgets(STDIN))));

        $tree[$a][] = $b;
        $tree[$b][] = $a;
    }

    return $tree;
}

function calculateSubtreesSizes(array $tree, int $rootVertex): array
{
    $sizes = [];

    dfs($tree, $rootVertex, 0, $sizes);

    return $sizes;
}

function dfs(array $tree, int $vertex, int $parent, array &$sizes): int 
{
    $size = 1;

    foreach ($tree[$vertex] as $nextVertex) {
        if ($nextVertex === $parent)
            {
                continue;
            }

        $size += dfs($tree, $nextVertex, $vertex, $sizes);
    }

    $sizes[$vertex] = $size;

    return $size;
}

function outputSizes(array $sizes, int $n): void
{
    for ($i = 1; $i <= $n; $i++) {
        echo $sizes[$i] . PHP_EOL;
    }
}

// メイン処理
$n = (int) trim(fgets(STDIN));
$tree = buildTree($n);
$sizes = calculateSubtreesSizes($tree, 1);
outputSizes($sizes, $n);
