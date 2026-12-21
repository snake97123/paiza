<?php

function readGrid(int $height): array
{
    $grid = [];
    for ($row = 0; $row < $height; $row++) {
        $grid[] = trim(fgets(STDIN));
    }

    return $grid;
}

function dfs(array &$grid, int $startRow, int $startCol): void
{
    $height = count($grid);
    $width = strlen($grid[0]);
    $directions = [[-1, 0], [1, 0], [0, -1], [0, 1], [-1, -1], [-1, 1], [1, -1], [1, 1]];

    // スタックに積む時点で白に変え、同じマスの重複登録を防ぐ。
    $grid[$startRow][$startCol] = '.';
    $stack = [[$startRow, $startCol]];

    while ($stack !== []) {
        [$row, $col] = array_pop($stack);

        foreach ($directions as [$dr, $dc]) {
            $nextRow = $row + $dr;
            $nextCol = $col + $dc;

            if ($nextRow < 0 || $nextRow >= $height || $nextCol < 0 || $nextCol >= $width) {
                continue;
            }

            if ($grid[$nextRow][$nextCol] === '#') {
                $grid[$nextRow][$nextCol] = '.';
                $stack[] = [$nextRow, $nextCol];
            }
        }
    }
}

function countBlackComponents(array $grid, int $height, int $width): int
{
    $count = 0;

    for ($row = 0; $row < $height; $row++) {
        for ($col = 0; $col < $width; $col++) {
            // 残っている黒マスは、まだ数えていない連結成分に属する。
            if ($grid[$row][$col] === '#') {
                $count++;
                dfs($grid, $row, $col);
            }
        }
    }

    return $count;
}

[$height, $width] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$grid = readGrid($height);
echo countBlackComponents($grid, $height, $width) . PHP_EOL;
