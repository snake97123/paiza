<?php

function readTree(): array
{
    $vertexCount = (int) fgets(STDIN);
    $tree = [];

    for ($vertex = 1; $vertex <= $vertexCount; $vertex++) {
        $tree[$vertex] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    }

    return $tree;
}

function inorderTraversal(array $tree, int $rootVertex): array
{
    // 各要素は [頂点番号, 出力するかどうか]。
    $stack = [[$rootVertex, false]];
    $order = [];

    while ($stack !== []) {
        [$vertex, $shouldOutput] = array_pop($stack);

        if ($shouldOutput) {
            $order[] = $vertex;
            continue;
        }

        [$left, $right] = $tree[$vertex];

        // 左の部分木 → 自分 → 右の部分木の順に処理するため、逆順に積む。
        if ($right !== 0) {
            $stack[] = [$right, false];
        }
        $stack[] = [$vertex, true];
        if ($left !== 0) {
            $stack[] = [$left, false];
        }
    }

    return $order;
}

$tree = readTree();
$rootVertex = 1;
echo implode("\n", inorderTraversal($tree, $rootVertex)), "\n";

