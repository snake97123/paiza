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

function preorder(array $tree, int $root): array
{
    $stack = [$root];
    $order = [];

    while ($stack !== []) {
        $vertex = array_pop($stack);
        $order[] = $vertex;
        [$left, $right] = $tree[$vertex];

        if ($right !== 0) {
            $stack[] = $right;
        }
        if ($left !== 0) {
            $stack[] = $left;
        }
    }

    return $order;
}

$tree = readTree();
echo implode("\n", preorder($tree, 1)), "\n";
