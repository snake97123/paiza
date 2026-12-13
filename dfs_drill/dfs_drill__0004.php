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

function postorderTraversal(array $tree, int $rootVertex): array
{
    $order = [];

    traverse($tree, $rootVertex, $order);

    return $order;
}

function traverse(array $tree, int $vertex, array &$order): void
{
    // 頂点が存在しない場合は処理を終了する。
    if ($vertex === 0) {
        return;
    }

    [$left, $right] = $tree[$vertex];

    // 左の部分木を探索する。
    traverse($tree, $left, $order);

    // 右の部分木を探索する。
    traverse($tree, $right, $order);

    // 自分自身を出力用配列に追加する。
    $order[] = $vertex;
}

$tree = readTree();
$rootVertex = 1;

echo implode("\n", postorderTraversal($tree, $rootVertex)), "\n";