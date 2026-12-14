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

function calculateDepths(array $tree, int $rootVertex): array
{
    $depths = [$rootVertex => 0];
    $stack = [$rootVertex];

    while ($stack !== []) {
        $vertex = array_pop($stack);

        foreach ($tree[$vertex] as $nextVertex) {
            // 探索済みの頂点はスキップする
            if (isset($depths[$nextVertex])) {
                continue;
            }

            // 親の深さに1を加える
            $depths[$nextVertex] = $depths[$vertex] + 1;

            $stack[] = $nextVertex;
        }
    }

    return $depths;
}

function outputDepths(array $depths, int $n): void
{
    for ($i = 1; $i <= $n; $i++) {
        echo $depths[$i] . PHP_EOL;
    }
}

// メイン処理
$n = (int) trim(fgets(STDIN));
$tree = buildTree($n);
$depths = calculateDepths($tree, 1);
outputDepths($depths, $n);
