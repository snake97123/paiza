<?php

function readGraph(): array
{
    $vertexCount = (int) fgets(STDIN);
    $nextVertices = [];

    for ($vertex = 1; $vertex <= $vertexCount; $vertex++) {
        $nextVertices[$vertex] = (int) fgets(STDIN);
    }

    return $nextVertices;
}

function traverse(array $graph, int $startVertex): array
{
    $path = [];
    $currentVertex = $startVertex;

    while ($currentVertex !== 0) {
        $path[] = $currentVertex;
        $currentVertex = $graph[$currentVertex];
    }

    return $path;
}

function printPath(array $path): void
{
    echo implode("\n", $path), "\n";
}

$graph = readGraph();
$path = traverse($graph, 1);
printPath($path);