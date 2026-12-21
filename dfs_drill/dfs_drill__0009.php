<?php

function buildGraph(int $n, int $m): array
{
    // 孤立した頂点にも空の隣接リストを用意する。
    $graph = array_fill(1, $n, []);

    for ($i = 0; $i < $m; $i++) {
        [$a, $b] = array_map('intval', explode(' ', trim(fgets(STDIN))));
        $graph[$a][] = $b;
        $graph[$b][] = $a;
    }

    return $graph;
}

function dfs(array $graph, int $startVertex, array &$visited): void
{
    $visited[$startVertex] = true;
    $stack = [$startVertex];

    while ($stack !== []) {
        $vertex = array_pop($stack);

        foreach ($graph[$vertex] as $nextVertex) {
            // スタックに積む時点で訪問済みにし、重複登録を防ぐ。
            if (!$visited[$nextVertex]) {
                $visited[$nextVertex] = true;
                $stack[] = $nextVertex;
            }
        }
    }
}

function countComponents(array $graph, int $n): int
{
    $visited = array_fill(1, $n, false);
    $count = 0;

    for ($vertex = 1; $vertex <= $n; $vertex++) {
        // 1回の探索で同じ連結成分の頂点をすべて訪問する。
        if (!$visited[$vertex]) {
            $count++;
            dfs($graph, $vertex, $visited);
        }
    }

    return $count;
}

[$n, $m] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$graph = buildGraph($n, $m);
echo countComponents($graph, $n) . PHP_EOL;
