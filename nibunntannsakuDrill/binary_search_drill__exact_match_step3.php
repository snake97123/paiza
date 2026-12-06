<?php

interface SearchStrategy
{
    public function search(array $a, int $x): int;
}

class FirstOccurrenceSearch implements SearchStrategy
{
    public function search(array $a, int $x): int
    {
        $left = 0;
        $right = count($a) - 1;
        $result = -1;

        while ($left <= $right) {
            $mid = intdiv($left + $right, 2);

            if ($a[$mid] < $x) {
                $left = $mid + 1;
                continue;
            }

            if ($a[$mid] > $x) {
                $right = $mid - 1;
                continue;
            }

            $result = $mid + 1;
            $right = $mid - 1;
        }

        return $result;
    }
}

class LastOccurrenceSearch implements SearchStrategy
{
    public function search(array $a, int $x): int
    {
        $left = 0;
        $right = count($a) - 1;
        $result = -1;

        while ($left <= $right) {
            $mid = intdiv($left + $right, 2);

            if ($a[$mid] < $x) {
                $left = $mid + 1;
                continue;
            }

            if ($a[$mid] > $x) {
                $right = $mid - 1;
                continue;
            }

            $result = $mid + 1;
            $left = $mid + 1;
        }

        return $result;
    }
}

// 入力値の取得
[$n, $x] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$a = array_map('intval', explode(' ', trim(fgets(STDIN))));

// インスタンスの生成
$firstSearch = new FirstOccurrenceSearch();
$lastSearch = new LastOccurrenceSearch();

// 探索処理
$first = $firstSearch->search($a, $x);
$last = $lastSearch->search($a, $x);

// 結果の出力
echo $first . ' ' . $last . PHP_EOL;